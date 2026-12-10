<?php
namespace App\Models;
use App\Core\Model;

class Deposit extends Model {
    protected static string $table = 'deposits';
}

class Withdrawal extends Model {
    protected static string $table = 'withdrawals';
}

class Notification extends Model {
    protected static string $table = 'notifications';
}
