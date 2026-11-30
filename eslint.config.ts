import antfu from "@antfu/eslint-config";

export default antfu(
  {
    stylistic: false,
    ignores: ["**/public/play/**", "**/plugins/*/index.js", "**/vendor/**"],
  },
  {
    rules: {
      // Ignore rules clashing with Oxfmt
      "unicorn/number-literal-case": "off",
    },
  },
);
