const fs = require("node:fs");
const path = require("node:path");

const source = path.resolve(__dirname, "../assets/js/blocks.js");
const outputDirectory = path.resolve(__dirname, "../build");
const output = path.join(outputDirectory, "blocks.js");

new Function(fs.readFileSync(source, "utf8"));
fs.mkdirSync(outputDirectory, { recursive: true });
fs.copyFileSync(source, output);
process.stdout.write("Built build/blocks.js\n");
