// scripts/make-zip.cjs
const path = require("path");
const { execFile } = require("child_process");
const bestzip = require("bestzip");

const pluginDir = __dirname + "/..";           // wp_balikovna
const outputZip = path.join(pluginDir, "..", "wp-balikovna.zip");

(async () => {
  try {
    await bestzip({
      source: [
        "wp_balikovna.php",
        "build/**/*",
        "assets/**/*",
        "includes/**/*",
        "readme.txt"
      ],
      destination: outputZip,
      cwd: pluginDir
    });
    console.info("Created zip:", outputZip);
  } catch (err) {
    console.error("Error creating zip:", err);
    process.exit(1);
  }
})();
