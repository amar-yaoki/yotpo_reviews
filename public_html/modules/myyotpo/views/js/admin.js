/**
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
