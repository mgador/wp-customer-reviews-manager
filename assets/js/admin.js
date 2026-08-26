(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", function () {
    var title = document.getElementById("title");
    var form = document.getElementById("post");

    if (title) {
      title.setAttribute("required", "required");
      title.setAttribute("aria-required", "true");
    }

    if (form && title) {
      form.addEventListener("submit", function (event) {
        if (!title.value.trim()) {
          event.preventDefault();
          title.focus();
          window.alert("Customer name is required before this review can be saved.");
        }
      });
    }

    document.querySelectorAll("[data-kaia-review-media]").forEach(function (field) {
      var select = field.querySelector("[data-kaia-review-media-select]");
      var remove = field.querySelector("[data-kaia-review-media-remove]");
      var input = field.querySelector("[data-kaia-review-media-id]");
      var preview = field.querySelector("[data-kaia-review-media-preview]");
      var frame;

      select.addEventListener("click", function () {
        if (frame) {
          frame.open();
          return;
        }

        frame = window.wp.media({
          title: "Select image",
          button: { text: "Use this image" },
          library: { type: "image" },
          multiple: false
        });

        frame.on("select", function () {
          var attachment = frame.state().get("selection").first().toJSON();
          var imageUrl = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
          input.value = attachment.id;
          preview.innerHTML = "";
          var image = document.createElement("img");
          image.src = imageUrl;
          image.alt = "";
          preview.appendChild(image);
          remove.hidden = false;
        });

        frame.open();
      });

      remove.addEventListener("click", function () {
        input.value = "";
        preview.innerHTML = "";
        remove.hidden = true;
      });
    });
  });
})();
