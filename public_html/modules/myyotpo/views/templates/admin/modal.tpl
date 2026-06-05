{**
 * 2024 Jorge Vargas.
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the End User License Agreement (EULA)
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize module for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    Jorge Vargas <https://addons.prestashop.com/en/2_community-developer?contributor=3167>
 * @copyright 2012-2024 Jorge Vargas
 * @license   End User License Agreement (EULA)
 *
 * @see      http://addons.prestashop.com/es/2_community?contributor=3167
 *
 * @version   1.0
 *}



<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#signUpMyYotpoModal">
  {l s='Create an account' mod='myyotpo'}
</button>

<button type="button" class="btn btn-warning" data-toggle="modal" data-target="#checkInstallationMyYotpoModal">
  <i class="icon-warning-sign"></i> {l s='Check Installation' mod='myyotpo'}
</button>

<p> </p>

<!-- Modal -->
<div class="modal fade" id="signUpMyYotpoModal" tabindex="-1" role="dialog" aria-labelledby="signUpMyYotpoModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="signUpMyYotpoModalLabel">{l s='Sign Up Form' mod='myyotpo'}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        {$registrationForm} {* HTML CONTENT *}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="checkInstallationMyYotpoModal" tabindex="-1" role="dialog" aria-labelledby="checkInstallationMyYotpoModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="checkInstallationMyYotpoModalLabel">{l s='Check Installation' mod='myyotpo'}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        {foreach from=$hookStatus key=hookName item=isActive}
          <div class="alert alert-{if $isActive}success{else}danger{/if}" role="alert">
            <strong>{$hookName}</strong>
            <span class="message">
              {if $isActive}{l s='is active' mod='myyotpo'}{else}{l s='is not active' mod='myyotpo'}{/if}
            </span>
            <button type="button" class="btn btn-outline-primary btn-sm myyotpo-install-hook" aria-label="Update {$hookName}" data-hook="{$hookName}">
              <i class="icon-refresh" style="pointer-events:none;"></i>
            </button>
          </div>
        {/foreach}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{literal}
<script async defer>
// @ts-check
/* global adminApiUrl */

"use strict";

// Check install hook buttons
/** @type { NodeListOf<HTMLButtonElement> } */
const handler = (event) => {
  event.stopPropagation();

  const hookName = event.target.dataset.hook;
  const url = new URL(window.location.href);
  url.searchParams.append("ajax", "1");
  url.searchParams.append("action", "installHookByName");
  url.searchParams.append("hookName", hookName);

  fetch(url)
  .then((response) => response.json())
  .then((data) => {
    if (data.success) {
      event.target.parentElement.classList.remove("alert-danger");
      event.target.parentElement.classList.add("alert-success");
      // update sibling strong.message
      event.target.parentElement.querySelector("span.message").innerHTML = "is active";
    } else {
      event.target.parentElement.classList.remove("alert-success");
      event.target.parentElement.classList.add("alert-danger");
      // update sibling strong.message
      event.target.parentElement.querySelector("span.message").innerHTML = "is not active";
    }
  })
  .catch((error) => {
    console.error("error", error);
    event.target.parentElement.classList.remove("alert-success");
    event.target.parentElement.classList.add("alert-danger");
  });
};

const installHookButtons = document.querySelectorAll(".myyotpo-install-hook");
installHookButtons.forEach((button) => {
  button.addEventListener("click", handler);
});

</script>
{/literal}
