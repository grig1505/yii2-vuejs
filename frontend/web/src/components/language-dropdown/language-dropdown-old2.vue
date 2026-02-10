<template>
  <div class="language languageFlag" :class="{'open-dropdown':dropdownLanguage}" @click="dropdownLanguage=!dropdownLanguage">
  <client-only>
    <div class="languageFlag language-icon">
      <img v-if="$i18n.locale==='ru'" class="languageFlag" src="../../assets/images/flag-ru.svg" alt="">
      <img v-if="$i18n.locale==='en'" class="languageFlag" src="../../assets/images/flag-en.svg" alt="">
      <img v-if="$i18n.locale==='cn'" class="languageFlag" src="../../assets/images/flag-zh.svg" alt="">
    </div>
    <div class="languageFlag language-dropdown" :class="{'open-dropdown':dropdownLanguage}">
      <ul>
        <nuxt-link :to="switchLocalePath('ru')">  <li @click="changeLanguage('ru')" :class="{'active':$i18n.locale==='ru'}">
         <img src="../../assets/images/flag-ru.svg" alt="russia-flag">Русский</li>
        </nuxt-link>
        <nuxt-link :to="switchLocalePath('en')">
        <li @click="changeLanguage('en')" :class="{'active':$i18n.locale==='en'}">
           <img src="../../assets/images/flag-en.svg" alt="english-flag">English
        </li>
        </nuxt-link>
        <nuxt-link :to="switchLocalePath('cn')">
        <li @click="changeLanguage('cn')" :class="{'active':$i18n.locale==='cn'}">
         <img src="../../assets/images/flag-zh.svg" alt="cn-flag">中國
        </li>
        </nuxt-link>


      </ul>
    </div>
  </client-only>
  </div>
</template>

<script src="./language-dropdown.js" scoped></script>

<style lang="scss" src="./language-dropdown.scss" scoped></style>
