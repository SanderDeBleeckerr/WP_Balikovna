// src/index.jsx
import React from "react";
import { createRoot } from "react-dom/client";
import { BalikovnaPicker } from "./BalikovnaPicker";

let root = null;

function getChosenShippingMethod() {
  const inputs = document.querySelectorAll('input[name^="shipping_method"]');
  for (const input of inputs) {
    if (input.checked) {
      return input.value; // e.g. "balikovna:1" or "flat_rate:2"
    }
  }
  return null;
}

function ensureBalikovnaMounted() {
  const el = document.getElementById("balikovna-root");
  if (!el) return;

  if (!root) {
    root = createRoot(el);
    root.render(<BalikovnaPicker rootElement={el} />);
  }
}

function updateBalikovnaVisibility() {
  const el = document.getElementById("balikovna-root");
  if (!el) return;

  const chosen = getChosenShippingMethod();
  const isBalikovna = chosen && chosen.startsWith("balikovna");

  if (isBalikovna) {
    // Show widget and make sure React is mounted
    el.style.display = "";
    ensureBalikovnaMounted();
  } else {
    // Hide widget and clear selected pickup point (hidden input)
    el.style.display = "none";
    const hidden = document.getElementById("balikovna_point_json");
    if (hidden) {
      hidden.value = "";
    }
  }
}

document.addEventListener("DOMContentLoaded", () => {
  updateBalikovnaVisibility();

  const $ = window.jQuery || window.$;

  if ($) {
    // WooCommerce triggers this when shipping methods / totals update
    $(document.body).on("updated_checkout", () => {
      updateBalikovnaVisibility();
    });

    // Also react instantly when user clicks a different shipping method
    $(document).on("change", 'input[name^="shipping_method"]', () => {
      updateBalikovnaVisibility();
    });
  } else {
    // Fallback without jQuery
    document.body.addEventListener("change", (e) => {
      if (
        e.target &&
        e.target.matches &&
        e.target.matches('input[name^="shipping_method"]')
      ) {
        updateBalikovnaVisibility();
      }
    });
  }
});
