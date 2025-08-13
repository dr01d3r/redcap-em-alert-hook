# REDCap EM For hooking into Alerts! 

For this module to function, a new hook must be injected into REDCap Core

- Class
   - `Classes/Alerts.php`
- Function
  - `sendNotification()`
- Approx Line number
  - `1427`

We are injecting this into the `else` at the very bottom of the function, ensuring that it only gets executed if the alert was sent successfully, and after all other core functionality has been processed (i.e. logging, cleanup).

```php
// EM_HOOK - Alert After
\ExternalModules\ExternalModules::callHook('redcap_module_alert_after', [
	$project_id,
	$alert_id, 
	$record, 
	$event_id, 
	$instrument, 
	$instance
]);
```

Here's a redacted version of the function with the hook to provide a little more context.

```php
// Sends a notification
function sendNotification($alert_id, $project_id, $record, $event_id, $instrument, $instance=1, $data=array())
{
	// stuff (removed)

	if (!$alertSentSuccesfully && $mail->emailApiConnectionError)
	{
		// stuff (removed)
	}
	elseif (!$alertSentSuccesfully)
	{
		// Failed to send
		// stuff (removed)
	}
	else
	{
		// stuff (removed)

		// EM_HOOK - Alert After
		\ExternalModules\ExternalModules::callHook('redcap_module_alert_after', [
			$project_id,
			$alert_id, 
			$record, 
			$event_id, 
			$instrument, 
			$instance
		]);
	}

	// Return status
	return $email_sent_ok;
}
```