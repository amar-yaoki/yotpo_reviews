{**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 *}

<div class="row" style="margin-bottom:1rem">
  <div class="col-lg-12">
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#signUpMyYotpoModal">
      <i class="icon-plus-sign"></i> {l s='Create an account' mod='myyotpo'}
    </button>
    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#checkInstallationMyYotpoModal">
      <i class="icon-warning-sign"></i> {l s='Check Installation' mod='myyotpo'}
    </button>
  </div>
</div>

<!-- Sign Up Modal -->
<div class="modal fade" id="signUpMyYotpoModal" tabindex="-1" role="dialog" aria-labelledby="signUpMyYotpoModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="signUpMyYotpoModalLabel">
          <i class="icon-plus-sign"></i> {l s='Sign Up' mod='myyotpo'}
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        {$registrationForm}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{l s='Close' mod='myyotpo'}</button>
      </div>
    </div>
  </div>
</div>

<!-- Check Installation Modal -->
<div class="modal fade" id="checkInstallationMyYotpoModal" tabindex="-1" role="dialog" aria-labelledby="checkInstallationMyYotpoModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="checkInstallationMyYotpoModalLabel">
          <i class="icon-warning-sign"></i> {l s='Check Installation' mod='myyotpo'}
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="myyotpo-section-desc">{l s='Verify that all required hooks are registered correctly. Click the refresh button next to any inactive hook to register it.' mod='myyotpo'}</p>
        {foreach from=$hookStatus key=hookName item=isActive}
          <div class="alert alert-{if $isActive}success{else}danger{/if} d-flex align-items-center justify-content-between" role="alert">
            <span>
              <strong>{$hookName}</strong>
              <span class="message">
                {if $isActive}
                  <span class="myyotpo-badge-api v1" style="background:#d4edda;color:#155724">✓ {l s='active' mod='myyotpo'}</span>
                {else}
                  <span class="myyotpo-badge-api v1" style="background:#f8d7da;color:#721c24">✗ {l s='inactive' mod='myyotpo'}</span>
                {/if}
              </span>
            </span>
            <button type="button" class="btn btn-outline-primary btn-sm myyotpo-install-hook" aria-label="Update {$hookName}" data-hook="{$hookName}">
              <i class="icon-refresh"></i>
            </button>
          </div>
        {/foreach}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">{l s='Close' mod='myyotpo'}</button>
      </div>
    </div>
  </div>
</div>

{literal}
<script async defer>
"use strict";

const handler = (event) => {
  event.stopPropagation();
  const button = event.target.closest('.myyotpo-install-hook');
  if (!button) return;
  const hookName = button.dataset.hook;
  const url = new URL(window.location.href);
  url.searchParams.append('ajax', '1');
  url.searchParams.append('action', 'installHookByName');
  url.searchParams.append('hookName', hookName);

  fetch(url)
    .then((r) => r.json())
    .then((data) => {
      const alert = button.closest('.alert');
      const msg = alert.querySelector('.message');
      if (data.success) {
        alert.className = 'alert alert-success d-flex align-items-center justify-content-between';
        msg.innerHTML = '<span class="myyotpo-badge-api v1" style="background:#d4edda;color:#155724">\u2713 active</span>';
      } else {
        alert.className = 'alert alert-danger d-flex align-items-center justify-content-between';
        msg.innerHTML = '<span class="myyotpo-badge-api v1" style="background:#f8d7da;color:#721c24">\u2717 inactive</span>';
      }
    })
    .catch(() => {
      button.closest('.alert').className = 'alert alert-danger d-flex align-items-center justify-content-between';
    });
};

document.querySelectorAll('.myyotpo-install-hook').forEach((btn) => {
  btn.addEventListener('click', handler);
});
</script>
{/literal}
