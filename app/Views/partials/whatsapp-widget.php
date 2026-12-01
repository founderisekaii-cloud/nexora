<?php

use Nexora\Core\View;

$waNumber = preg_replace('/[^0-9]/', '', (string) ($site['contact']['whatsapp_number'] ?? ''));
$waMsg = rawurlencode((string) ($site['contact']['whatsapp_default_message'] ?? 'Hello Nexora Technologies, I would like to discuss a project or service enquiry.'));
if ($waNumber === '') {
    // Graceful link to contact form WhatsApp/direct enquiry when number isn't configured yet
    return;
}
$waHref = "https://wa.me/{$waNumber}?text={$waMsg}";
?>
<a href="<?= View::e($waHref) ?>"
   target="_blank"
   rel="noopener noreferrer"
   class="whatsapp-float"
   aria-label="Chat with Nexora Technologies on WhatsApp">
  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
    <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm5.6 14.2c-.2.6-1.3 1.1-1.9 1.2-.5.1-1.1.1-1.8-.1a14 14 0 0 1-5.8-3.7A9.4 9.4 0 0 1 6.4 9c0-.8.4-1.5.9-1.9.2-.2.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.7 1.8c.1.2 0 .4-.1.6l-.4.5c-.2.2-.3.3-.1.6a8 8 0 0 0 1.4 1.8 7 7 0 0 0 2.1 1.3c.3.1.5.1.6-.1l.6-.7c.2-.2.4-.2.6-.1l1.7.8c.3.1.4.3.5.4.1.2.1.7-.1 1.1Z"/>
  </svg>
  <span>WhatsApp Us</span>
</a>
