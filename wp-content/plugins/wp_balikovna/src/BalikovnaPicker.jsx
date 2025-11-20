// src/BalikovnaPicker.jsx
import React, { useEffect, useState } from "react";

const BALIKOVNA_IFRAME_SRC =
  "https://b2c.cpost.cz/locations/?type=BALIKOVNY";

export function BalikovnaPicker({
  rootElement,
  hiddenFieldId = "balikovna_point_json",
}) {
  const [selectedPoint, setSelectedPoint] = useState(null);
  const [isOpen, setIsOpen] = useState(false);

  useEffect(() => {
    function handleMessage(event) {
      // Accept only messages from Balikovna / Ceska posta domain
      if (event.origin !== "https://b2c.cpost.cz") return;
      if (!event.data || event.data.message !== "pickerResult") return;

      const { point, phone } = event.data;
      if (!point) return;

      const result = {
        ...point,
        phone: phone || null,
      };

      setSelectedPoint(result);
      setIsOpen(false); // close modal after choosing

      // Store selection in a hidden input (for form submission / WooCommerce etc.)
      if (rootElement) {
        let input = document.getElementById(hiddenFieldId);
        if (!input) {
          input = document.createElement("input");
          input.type = "hidden";
          input.id = hiddenFieldId;
          input.name = hiddenFieldId;
          rootElement.appendChild(input);
        }
        input.value = JSON.stringify(result);
      }
    }

    window.addEventListener("message", handleMessage);
    return () => window.removeEventListener("message", handleMessage);
  }, [rootElement, hiddenFieldId]);

  const label =
    selectedPoint?.name ||
    selectedPoint?.companyName ||
    "No pickup point selected yet";

  return (
    <div className="balikovna-picker">
      {/* Compact row */}
      <div className="balikovna-summary-row">
        <div className="balikovna-summary-text">
          <strong>Balíkovna pickup point</strong>
          <div className="balikovna-summary-label">{label}</div>
        </div>

        <button
          type="button"
          className="balikovna-button"
          onClick={() => setIsOpen(true)}
        >
          {selectedPoint ? "Change pickup point" : "Choose pickup point"}
        </button>
      </div>

      {/* Modal with iframe */}
      {isOpen && (
        <div className="balikovna-modal-backdrop" onClick={() => setIsOpen(false)}>
          <div
            className="balikovna-modal"
            onClick={(e) => e.stopPropagation()} // prevent closing when clicking inside
          >
            <div className="balikovna-modal-header">
              <h3>Choose Balíkovna pickup point</h3>
              <button
                type="button"
                className="balikovna-modal-close"
                onClick={() => setIsOpen(false)}
              >
                ×
              </button>
            </div>

            <div className="balikovna-modal-body">
              <iframe
                title="Výběr místa pro vyzvednutí zásilky"
                src={BALIKOVNA_IFRAME_SRC}
                allow="geolocation"
                style={{
                  width: "100%",
                  height: "500px",
                  border: "none",
                }}
              ></iframe>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
