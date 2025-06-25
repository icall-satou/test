<?php

namespace App\Repositories\filter;

interface SesStatisticsRepositoryInterface
{
    public function getSesStatistics($client_id, $client_code, $instance_name);
}
