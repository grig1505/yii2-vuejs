<template>
  <div class="news-page">
    <page-title :title="$t('NEWS_PAGE_TITLE')"/>
    <div class="title">
     {{news.title}}
      <div class="date">
        {{news.date}}
      </div>

    </div>
     <html-content class="content" :content="news.content"/>
  </div>
</template>

<script src="./index.js"></script>
<style scoped lang="scss" src="./index.scss"></style>
