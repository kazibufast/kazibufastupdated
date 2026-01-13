<?php

namespace App\Services;

use \RouterOS\Client;
use \RouterOS\Query;

class MikrotikService
{
    protected Client $client;

    public function queueJob($method, $params){ // for queueing only use this for submitPayment for the payment not to be interrupted
        $this->client = new Client([
            'host'      => $params->host,
            'user'      => $params->user,
            'pass'      => $params->pass,
            'port'      => $params->port,
            'attempts'  => 3,
            'delay'     => 2,
            'timeout'   => 20,
        ]);
        return $this->{$method}($params);
    }


    public function setProfile($params) { //can be use directly and queue if use in submitPayment
        $query = (new Query('/ppp/secret/print'))->where('password', $params->password);
        $result = $this->client->query($query)->read();
        if (count($result) === 0) {
            return response()->json(['error' => 'User not found']);
        }
        $secretId = $result[0]['.id'];
        $setQuery = (new Query('/ppp/secret/set'))->equal('.id', $secretId)->equal('profile', $params->profile);
        $response = $this->client->query($setQuery)->read();
        $name = $result[0]['name'];
        $this->removeActive($name);
        return $response;
    }

    public function createSecret($params){
        $query = (new Query('/ppp/secret/add'))
            ->equal('name', $params->name)
            ->equal('password', $params->password)
            ->equal('service', 'pppoe')
            ->equal('profile', $params->profile);

        $response = $this->client->query($query)->read();
        return $response;
    }

    public function updateSecret($params){
        $query = (new Query('/ppp/secret/set'))->equal('.id', $params->mikrotik_id)->equal('profile', $params->mikrotik_profile)->equal('password', $params->mikrotik_password)->equal('name', $params->mikrotik_name);
        $response = $this->client->query($query)->read();
        return $response;
    }

    public function removeActive($name){
        $query = (new Query('/ppp/active/print'))->where('name', $name);
        $result = $this->client->query($query)->read();

        if (count($result) === 0) {
            return false; // No active session found
        }

        // Get the .id of the active session
        $id = $result[0]['.id'];

        // Remove the active session
        $removeQuery = (new Query('/ppp/active/remove'))->equal('.id', $id);
        $this->client->query($removeQuery)->read();

        return true;
    }

}
