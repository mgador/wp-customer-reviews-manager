(function () {
  "use strict";

  function initDesktopRow(row) {
    var originalGroup = row.querySelector(".kaia-reviews__group");

    function updateAnimation() {
      var needsMarquee = originalGroup.getBoundingClientRect().width > row.getBoundingClientRect().width;
      row.classList.toggle("kaia-reviews__row--animated", needsMarquee);
    }

    updateAnimation();

    if (typeof ResizeObserver === "function") {
      var observer = new ResizeObserver(updateAnimation);
      observer.observe(row);
      observer.observe(originalGroup);
    } else {
      window.addEventListener("resize", updateAnimation);
    }
  }

  function initReviews(section) {
    section.querySelectorAll(".kaia-reviews__marquee--desktop [data-kaia-reviews-row]").forEach(initDesktopRow);

    var modal = section.querySelector("[data-kaia-reviews-modal]");
    var modalImage = section.querySelector("[data-kaia-reviews-modal-image]");
    var closeButton = section.querySelector("[data-kaia-reviews-close]");
    var returnFocus = null;

    if (!modal || !modalImage || !closeButton) {
      return;
    }

    function openModal(button) {
      var source = button.getAttribute("data-kaia-review-screenshot");

      if (!source) {
        return;
      }

      returnFocus = button;
      modalImage.src = source;
      modalImage.alt = button.getAttribute("data-kaia-review-alt") || "Original customer feedback";
      modal.classList.add("is-open");
      modal.setAttribute("aria-hidden", "false");
      document.documentElement.classList.add("kaia-reviews-modal-open");
      closeButton.focus({ preventScroll: true });
    }

    function closeModal() {
      if (!modal.classList.contains("is-open")) {
        return;
      }

      modal.classList.remove("is-open");
      modal.setAttribute("aria-hidden", "true");
      document.documentElement.classList.remove("kaia-reviews-modal-open");
      modalImage.removeAttribute("src");

      if (returnFocus && document.contains(returnFocus)) {
        returnFocus.focus({ preventScroll: true });
      }
    }

    section.addEventListener("click", function (event) {
      var trigger = event.target.closest("[data-kaia-review-screenshot]");

      if (trigger && section.contains(trigger)) {
        openModal(trigger);
      }
    });

    closeButton.addEventListener("click", closeModal);
    modal.addEventListener("click", function (event) {
      if (event.target === modal) {
        closeModal();
      }
    });

    document.addEventListener("keydown", function (event) {
      if (!modal.classList.contains("is-open")) {
        return;
      }

      if (event.key === "Escape") {
        closeModal();
      } else if (event.key === "Tab") {
        event.preventDefault();
        closeButton.focus();
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[data-kaia-reviews]").forEach(initReviews);
  });
})();
