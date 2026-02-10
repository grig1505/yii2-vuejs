<template>
  <div class="about-us">
    <page-title :title="$t('COMPANY_PAGE_TITLE')" />
    <div class="about-us-wrap">
      <company-menu />
      <div class="content">
        <div class="title">
          {{ content.title }}
          <div v-if="namepage == 'technical-center'" >
          <br>
          <button-link typeform="feedback-usl-modal" stylecolor="blue" />
          </div>
        </div>
    
        <div class="html-content" v-if="namepage == 'career' && $i18n.locale === 'ru'">
          <hhru />
          <br>
        </div>
        <html-content :content="content.content" />
      </div>
    </div>
  </div>
</template>

<script src="./page.js"></script>

<style scoped lang="scss" src="./page.scss"></style>
