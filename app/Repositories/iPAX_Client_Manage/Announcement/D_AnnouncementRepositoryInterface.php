<?php

namespace App\Repositories\iPAX_Client_Manage\Announcement;

interface D_AnnouncementRepositoryInterface
{
    public function store($data);
    public function all();
    public function find($id);
    public function update($id, $data);
}
