<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Pii;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SecurityEventsController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(config('account_security.audit_enabled') || config('account_security.link_audit_enabled', true), 404);
        $filters = $request->validate([
            'ip' => ['nullable', 'ip'],
            'user_id' => ['nullable', 'integer', 'min:1'],
            'link_id' => ['nullable', 'integer', 'min:1'],
            'event' => ['nullable', 'in:visit,link.created,link.continued,link.visit'],
        ]);
        $fields = ['id','user_id','link_id','event','ip_address','ip_index','country','city','user_agent','route','destination_url','created_at'];
        $events = DB::table('security_events')->select($fields);
        $clicks = DB::table('link_clicks')->select('id',DB::raw('viewer_user_id as user_id'),'link_id',DB::raw("'link.visit' as event"),'ip_address','ip_index','country','city','user_agent',DB::raw("'link.preview' as route"),'destination_url','created_at');
        $query = DB::query()->fromSub($events->unionAll($clicks),'records');
        if (!empty($filters['ip'])) {
            $query->where(fn ($query) => $query->where('ip_index', Pii::ip($filters['ip']))->orWhere('ip_address', $filters['ip']));
        }
        foreach (['user_id' => 'user_id', 'link_id' => 'link_id', 'event' => 'event'] as $field => $column) {
            if (!empty($filters[$field])) {
                $query->where($column, $filters[$field]);
            }
        }
        return response()->view('admin.security-events', ['events' => $query->orderByDesc('created_at')->orderByDesc('id')->paginate(25)->withQueryString()])
            ->header('Cache-Control', 'private, no-store');
    }
}
