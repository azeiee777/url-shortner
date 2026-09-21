<?php

return [
    // Acknowledgement is not proof: an operator must inspect the remote DB/user grants.
    'staging_database_isolated' => env('STAGING_DATABASE_ISOLATED', false),
];
