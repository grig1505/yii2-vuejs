module.exports = {
  root: true,
  env: {
    browser: true,
    node: true
  },
/*   parserOptions: {
    parser: 'babel-eslint'
  }, */
  extends: [
    //'plugin:vue/essential'
    '@nuxtjs/eslint-config-typescript',
    'plugin:prettier/recommended',
    'plugin:nuxt/recommended',
  ],
  // required to lint *.vue files
  plugins: [
  /*   'vue' */
  ],
  // add your custom rules here
  rules: {
 /*    "arrow-parens": 0,
    "generator-star-spacing": 0,
    "semi":[
      "error",
      "never",
    ],
    "indent": [
      "error",
      2
    ],
    "space-before-function-paren": [
      "error",
      "never"
    ],
    "comma-dangle": [
      "error",
      "always-multiline"
    ],
    "ter-indent": [
      true,
      4,
      {
        "SwitchCase": true
      }
    ], */
  }
}
