<?php
/** The Book a Demo modal: name, email, phone, website URL. Opens over a blurred page. */
if (!defined('BRIX_APP')) { http_response_code(404); exit; }
$phoneRequired = (bool) config('phone_required', true);
$privacy = (string) config('privacy_url', '');
$scheduler = (string) config('scheduler_url', '');
$req = '<span class="req" aria-hidden="true">*</span>';
?>
<dialog class="modal" id="demo-modal" aria-labelledby="demo-title" data-modal>
  <button class="modal__close" type="button" aria-label="Close" data-close-modal><?= icon('close') ?></button>

  <div data-view="form">
    <span class="modal__icon" aria-hidden="true"><?= icon('lock') ?></span>
    <h2 class="modal__title" id="demo-title">Unlock your revenue <em>results</em></h2>
    <p class="modal__desc">Book a quick BRIX demo. Your results appear as soon as you submit.</p>

    <div class="form-alert" role="alert" data-form-alert hidden></div>

    <form class="demo-form" novalidate data-demo-form>
      <div class="field" data-field="full_name">
        <label for="f-name">Name <?= $req ?></label>
        <div class="input-shell">
          <input id="f-name" name="full_name" type="text" autocomplete="name" required maxlength="120" aria-describedby="f-name-error">
        </div>
        <p class="field__error" id="f-name-error" data-error-for="full_name" hidden></p>
      </div>

      <div class="field" data-field="email">
        <label for="f-email">Email <?= $req ?></label>
        <div class="input-shell">
          <input id="f-email" name="email" type="email" inputmode="email" autocomplete="email" required maxlength="190" aria-describedby="f-email-error" placeholder="you@yourstore.com">
        </div>
        <p class="field__error" id="f-email-error" data-error-for="email" hidden></p>
      </div>

      <div class="field" data-field="phone">
        <label for="f-phone">Phone <?= $phoneRequired ? $req : '<span class="opt">(optional)</span>' ?></label>
        <div class="input-shell">
          <input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel"<?= $phoneRequired ? ' required' : '' ?> maxlength="24" aria-describedby="f-phone-error" placeholder="+1 555 010 2030">
        </div>
        <p class="field__error" id="f-phone-error" data-error-for="phone" hidden></p>
      </div>

      <div class="field" data-field="store_url">
        <label for="f-store">Website URL <?= $req ?></label>
        <div class="input-shell">
          <input id="f-store" name="store_url" type="text" inputmode="url" autocomplete="url" autocapitalize="off" spellcheck="false" required maxlength="255" aria-describedby="f-store-error" placeholder="yourstore.com">
        </div>
        <p class="field__error" id="f-store-error" data-error-for="store_url" hidden></p>
      </div>

      <!-- Spam trap: hidden from people, often filled in by bots. -->
      <div class="hp" aria-hidden="true">
        <label for="f-website">Leave this empty</label>
        <input id="f-website" name="website" type="text" tabindex="-1" autocomplete="off">
      </div>

      <button class="btn btn--primary btn--lg btn--block btn--submit" type="submit" data-submit>
        <span class="btn__spinner" aria-hidden="true"></span>
        <span data-submit-label>Book My Demo &amp; Reveal Results</span>
      </button>
      <p class="form-fine">We only use your details to arrange your demo.<?php if ($privacy !== ''): ?> <a href="<?= e($privacy) ?>"<?= link_attrs($privacy) ?>>Privacy policy</a><?php endif; ?></p>
    </form>
  </div>

  <div class="modal__done" data-view="done" hidden>
    <span class="modal__icon modal__icon--ok" aria-hidden="true"><?= icon('check') ?></span>
    <h2 class="modal__title" id="demo-done-title" tabindex="-1" data-done-title>You're booked in</h2>
    <p class="modal__desc" data-done-text>The BRIX team will email you to set a time for your demo.</p>
    <button class="btn btn--primary btn--lg btn--block" type="button" data-view-results>View my results</button>
    <?php if ($scheduler !== ''): ?>
      <a class="btn btn--outline btn--lg btn--block" href="<?= e($scheduler) ?>"<?= link_attrs($scheduler) ?>>Pick a demo time</a>
    <?php endif; ?>
  </div>
</dialog>
