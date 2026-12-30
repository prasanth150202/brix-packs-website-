<?php if (!defined('BRIX_APP')) { http_response_code(404); exit; } ?>
<div class="unlock-bar" data-unlock-bar aria-hidden="true">
  <span class="unlock-bar__text"><?= icon('lock', 'ic ic--sm') ?>Your results are ready</span>
  <button class="btn btn--primary btn--sm" type="button" data-open-demo tabindex="-1">Unlock</button>
</div>
