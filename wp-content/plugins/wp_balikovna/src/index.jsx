// src/index.jsx
import React from "react";
import { createRoot } from "react-dom/client";
import { BalikovnaPicker } from "./BalikovnaPicker";

document.addEventListener("DOMContentLoaded", () => {
  const el = document.getElementById("balikovna-root");
  if (!el) return;

  const root = createRoot(el);
  root.render(<BalikovnaPicker rootElement={el} />);
});
