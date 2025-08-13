<?php
namespace AlertHook\ExternalModule;

use Exception;

trait ModuleUtils {
    function handleAlertSent($project_id, $alert_id, $record, $event_id, $instrument, $instance) {
        try {
            // get your token and url from the project settings
            $api_url = $this->getProjectSetting("api-url", $project_id);
            $api_token = $this->getProjectSetting("api-token", $project_id);
            // exit early if the api url or token is empty
            if (empty($api_url) || empty($api_token)) {
                // log a message or just exit silently
                return;
            }
            // TODO get any Alert context you need to send to the api
            //   i.e. the alert number
//            $this->log("Our Alert Hook Fired Successfully!");
            $this->log(print_r([
                "project_id" => $project_id,
                "alert_id" => $alert_id,
                "record" => $record,
                "event_id" => $event_id,
                "instrument" => $instrument,
                "instance" => $instance
            ], true));
            // TODO call your API and handle the result (i.e. check for errors, etc.)
            $result = $this->apiExternal($api_url, $api_token);
        } catch (Exception $ex) {
            $this->log($ex->getMessage());
        }
    }
}