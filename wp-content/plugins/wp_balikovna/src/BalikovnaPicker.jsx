// src/BalikovnaPicker.jsx
import React, { useEffect, useState } from "react";

const BALIKOVNA_IFRAME_SRC =
  "https://b2c.cpost.cz/locations/?type=BALIKOVNY";

export function BalikovnaPicker({ rootElement, hiddenFieldId = "balikovna_point_json" }) {
  const [selectedPoint, setSelectedPoint] = useState(null);

  useEffect(() => {
    function handleMessage(event) {
      // Accept only messages from Balikovna / Ceska posta domain
      if (event.origin !== "https://b2c.cpost.cz") return;
      const isPickerResult = event.data.message === "pickerResult" || event.data.message === ".pickerResult";
      if (!event.data || !isPickerResult) return;

      const { point, phone } = event.data;

      if (!point) return;

      const result = {
        ...point,
        phone: phone || null
      };

      setSelectedPoint(result);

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

  return (
    <div className="balikovna-picker">
      <iframe
        title="Výběr místa pro vyzvednutí zásilky"
        src={BALIKOVNA_IFRAME_SRC}
        allow="geolocation"
        style={{
          width: "100%",
          minHeight: "800px",
          border: "none"
        }}
      ></iframe>

      {selectedPoint && (
        <div
          className="balikovna-selected"
          style={{ marginTop: "1rem", padding: "1rem", border: "1px solid #ddd" }}
        >
          <h3>Vybrané výdejní místo</h3>

          <p>
            <strong>{selectedPoint.name || selectedPoint.companyName}</strong>
          </p>

          <p>
            {selectedPoint.street && <span>{selectedPoint.street}, </span>}
            {selectedPoint.city && <span>{selectedPoint.city}, </span>}
            {selectedPoint.zip && <span>{selectedPoint.zip}</span>}
          </p>

          {selectedPoint.id && <p>ID pobočky: {selectedPoint.id}</p>}

          {selectedPoint.phone && <p>Telefon: {selectedPoint.phone}</p>}
        </div>
      )}
    </div>
  );
}
