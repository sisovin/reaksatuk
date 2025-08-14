document.addEventListener("DOMContentLoaded", function () {
  // Add any client-side functionality needed
  // For example, handling the color selection in create note form
  const colorButtons = document.querySelectorAll('button[type="button"]');
  colorButtons.forEach((button) => {
    button.addEventListener("click", function () {
      document.querySelectorAll(".color-button").forEach((btn) => {
        btn.classList.remove("ring-4", "ring-gray-500");
      });
      this.classList.add("ring-4", "ring-gray-500");
      document.querySelector('input[name="color"]').value = this.dataset.color;
    });
  });
});
