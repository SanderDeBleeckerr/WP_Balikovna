// This file serves as the main entry point for the JavaScript code. 
// It initializes the plugin and may include event listeners or API calls.

import React from 'react';
import ReactDOM from 'react-dom';
import ExampleComponent from './components/ExampleComponent';

document.addEventListener('DOMContentLoaded', () => {
    const rootElement = document.getElementById('my-plugin-root');
    if (rootElement) {
        ReactDOM.render(<ExampleComponent />, rootElement);
    }
});