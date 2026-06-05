/**
 * myyotpo -- Yotpo Integration Module for PrestaShop
 *
 * @author    Amar Amoretti <amar@yaoki.academy>
 * @copyright 2026 Amar Amoretti -- https://yaoki.academy
 * @license   Non-Commercial (see LICENSE-NC.md)
 *
 * @version   1.4.7
 */

"use strict";

document.addEventListener("DOMContentLoaded", function () {
  const { osFinished } = window.myYotpoModule;

  /** @type { number[] } */
  const orderStatusIds = osFinished.map((value /** @type { string } */) =>
    parseInt(value)
  );

  /** @type { HTMLInputElement[] } */
  const checkboxes = document.querySelectorAll(
    "[name='MY_YOTPO_OS_FINISHED[]']"
  );

  if (checkboxes) {
    checkboxes.forEach((checkbox) => {
      if (orderStatusIds.includes(parseInt(checkbox.value))) {
        checkbox.checked = true;
      }
    });
  }
});
