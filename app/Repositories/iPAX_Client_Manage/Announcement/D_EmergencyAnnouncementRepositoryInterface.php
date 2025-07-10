<?php

namespace App\Repositories\iPAX_Client_Manage\Announcement;

interface D_EmergencyAnnouncementRepositoryInterface
{
    public function store($data);
    public function get($client_account_id);
    public function find($id);
    public function update($id, $message);
}
