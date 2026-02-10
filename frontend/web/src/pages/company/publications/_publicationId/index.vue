<template>
  <div class="publication-page">
    <page-title :title="$t('COMPANY_PAGE_TITLE')"/>
    <div class="publication-wrap">
      <company-menu/>
      <div class="publication-container">
        <div class="content">
          <div class="title">
            {{publication.title}}
<!--            <div class="date">-->
<!--              {{publication.date}}-->
<!--            </div>-->
          </div>
          <html-content :content="publication.content"/>
        </div>
      </div>

    </div>

  </div>
</template>

<script src="./index.js"></script>
<style scoped lang="scss" src="./index.scss"></style>
