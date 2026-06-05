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
  (function e() {
    var e = document.createElement("script");
    e.type = "text/javascript";
    e.async = true;
    e.defer = true;
    e.src = "//staticw2.yotpo.com/" + yotpoAppkey + "/widget.js";
    var t = document.getElementsByTagName("script")[0];
    t.parentNode.insertBefore(e, t);
  })();

  // Fix M9: guard against null if element is not present on this page
  if (false === yotpoReviewsTab) {
    var reviewsTabElem = document.querySelector(".yotpo.testimonials");
    if (reviewsTabElem) {
      reviewsTabElem.classList.add("invisible");
    }
  }
});
