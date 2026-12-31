<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Converts existing rows between readable and encrypted form. Safe to run repeatedly. */
final class PiiBackfill
{
    private const IP_TABLES = ['link_clicks', 'security_events'];

    public static function encryptUsers(): int
    {
        $changed = 0;
        DB::table('users')->select('id', 'name', 'email', 'email_index')->chunkById(200, function ($users) use (&$changed) {
            DB::transaction(function () use ($users, &$changed) {
                foreach ($users as $user) {
                    if ($user->email_index && Pii::isEncrypted($user->email) && Pii::isEncrypted($user->name)) {
                        continue;
                    }
                    $name = Pii::decrypt($user->name);
                    $email = Pii::decrypt($user->email);
                    DB::table('users')->where('id', $user->id)->update([
                        'name' => Pii::encrypt($name), 'email' => Pii::encrypt($email), 'email_index' => Pii::email($email),
                    ]);
                    self::syncSearchTokens($user->id, $name, $email);
                    $changed++;
                }
            });
        });

        return $changed;
    }

    public static function syncSearchTokens(int $userId, ?string $name, ?string $email): void
    {
        DB::table('user_search_tokens')->where('user_id', $userId)->delete();
        DB::table('user_search_tokens')->insert(array_map(
            fn ($token) => ['user_id' => $userId, 'token' => $token], Pii::searchTokens($name, $email)
        ));
    }

    /** Encrypts recorded IP addresses, and replaces homepage first-visit IPs with their keyed hash. */
    public static function encryptVisitorData(): int
    {
        $changed = 0;
        foreach (self::IP_TABLES as $table) {
            DB::table($table)->select('id', 'ip_address')->whereNotNull('ip_address')->whereNull('ip_index')
                ->chunkById(500, function ($rows) use ($table, &$changed) {
                    DB::transaction(function () use ($rows, $table, &$changed) {
                        foreach ($rows as $row) {
                            $ip = Pii::decrypt($row->ip_address);
                            DB::table($table)->where('id', $row->id)->update(['ip_address' => Pii::encrypt($ip), 'ip_index' => Pii::ip($ip)]);
                            $changed++;
                        }
                    });
                });
        }
        DB::table('unsafe_urls')->select('id', 'ip_address')->whereNotNull('ip_address')->whereRaw('LENGTH(ip_address) <= 45')
            ->chunkById(500, function ($rows) use (&$changed) {
                foreach ($rows as $row) {
                    DB::table('unsafe_urls')->where('id', $row->id)->update(['ip_address' => Pii::encrypt($row->ip_address)]);
                    $changed++;
                }
            });
        DB::table('visits')->select('id', 'ip_address')->whereRaw('LENGTH(ip_address) <= 45')
            ->chunkById(500, function ($rows) use (&$changed) {
                foreach ($rows as $row) {
                    $index = Pii::ip($row->ip_address);
                    // A returning visitor may already have been recorded under the new form.
                    if (DB::table('visits')->where('ip_address', $index)->exists()) {
                        DB::table('visits')->where('id', $row->id)->delete();
                    } else {
                        DB::table('visits')->where('id', $row->id)->update(['ip_address' => $index]);
                    }
                    $changed++;
                }
            });

        return $changed;
    }

    public static function decryptAll(): void
    {
        DB::table('users')->select('id', 'name', 'email')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('users')->where('id', $row->id)->update(['name' => Pii::decrypt($row->name), 'email' => Pii::decrypt($row->email)]);
            }
        });
        foreach ([...self::IP_TABLES, 'unsafe_urls'] as $table) {
            DB::table($table)->select('id', 'ip_address')->whereNotNull('ip_address')->chunkById(500, function ($rows) use ($table) {
                foreach ($rows as $row) {
                    DB::table($table)->where('id', $row->id)->update(['ip_address' => Pii::decrypt($row->ip_address)]);
                }
            });
        }
    }
}
