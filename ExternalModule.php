<?php
namespace AlertHook\ExternalModule;

use ExternalModules\AbstractExternalModule;
use ExternalModules\ExternalModules;

require_once 'classes\APIUtils.php';
require_once 'classes\ModuleUtils.php';
require_once 'classes\REDCapUtils.php';

class ExternalModule extends AbstractExternalModule {
    use APIUtils;
    use ModuleUtils;
    use REDCapUtils;

    function redcap_data_entry_form($project_id, $record, $instrument, $event_id, $group_id, $repeat_instance)
    {
        $this->preout([
            "project_id" => $project_id,
            "record" => $record,
            "event_id" => $event_id,
            "instrument" => $instrument,
            "group_id" => $group_id,
            "repeat_instance" => $repeat_instance
        ]);
    }

    function redcap_module_alert_after($project_id, $alert_id, $record, $event_id, $instrument, $instance) {
        $this->handleAlertSent($project_id, $alert_id, $record, $event_id, $instrument, $instance);
    }
}