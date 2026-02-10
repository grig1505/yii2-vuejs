<template>
  <div class="language languageFlag" :class="{'open-dropdown':dropdownLanguage}" @click="dropdownLanguage=!dropdownLanguage">
  <!--<client-only>-->
    <div class="languageFlag language-icon">
      <div v-if="$i18n.locale==='ru'" class="languageFlag">RU</div>
      <div v-if="$i18n.locale==='en'" class="languageFlag">EN</div>
      <div v-if="$i18n.locale==='cn'" class="languageFlag">CN</div>
      <div v-if="$i18n.locale==='tr'" class="languageFlag">TR</div>
      <!--img v-if="$i18n.locale==='ru'" class="languageFlag" src="../../assets/images/flag-ru.svg" alt="">
      <img v-else-if="$i18n.locale==='en'" class="languageFlag" src="../../assets/images/flag-en.svg" alt="">
      <img v-else-if="$i18n.locale==='cn'" class="languageFlag" src="../../assets/images/flag-zh.svg" alt="">
      <img v-else-if="$i18n.locale==='tr'" class="languageFlag" src="../../assets/images/flag-tr.svg" alt=""-->
    </div>
    <div class="languageFlag language-dropdown" :class="{'open-dropdown':dropdownLanguage}">
      <ul>
        <a :href="switchLocalePath('ru')">  <li @click="changeLanguage('ru')" :class="{'active':$i18n.locale==='ru'}">
         <img src="../../assets/images/flag-ru.svg" alt="russia-flag">Русский</li>
        </a>
        <a :href="isProduct ? `/en${url}` : switchLocalePath('en')">
        <li @click="changeLanguage('en')" :class="{'active':$i18n.locale==='en'}">
           <img src="../../assets/images/flag-en.svg" alt="english-flag">English
        </li>
        </a>
        <a :href="isProduct ? `/cn${url}` : switchLocalePath('cn')">
        <li @click="changeLanguage('cn')" :class="{'active':$i18n.locale==='cn'}">
         <img src="../../assets/images/flag-zh.svg" alt="cn-flag">中國
        </li>
        </a>
        <a :href="isProduct ? `/tr${url}` : switchLocalePath('tr')">
        <li @click="changeLanguage('tr')" :class="{'active':$i18n.locale==='tr'}">
         <img src="../../assets/images/flag-tr.svg" alt="tr-flag">Türkçe
        </li>
        </a>
        <!--a :href="'https://utstr.com.tr'">
        <li>
         <img src="../../assets/images/flag-tr.svg" alt="tr-flag">Turkey
        </li>
        </a-->
      </ul>
    </div>
  <!--</client-only>-->
  </div>
</template>

<script src="./language-dropdown.js" scoped></script>

<style lang="scss" src="./language-dropdown.scss" scoped></style>
