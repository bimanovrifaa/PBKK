<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table         = 'activity_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'activity', 'description', 'ip_address', 'created_at'];

    public static function record(?int $userId, string $activity, string $description = '', ?string $ipAddress = null): void
    {
        $model = new self();
        $model->insert([
            'user_id'     => $userId,
            'activity'    => $activity,
            'description' => $description,
            'ip_address'  => $ipAddress ?? (service('request') ? service('request')->getIPAddress() : '127.0.0.1'),
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
