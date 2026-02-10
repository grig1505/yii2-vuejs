<template>
  <div
      :class="{
      big: size === 'big',
      small: size === 'small',
      smalleft: size === 'smalleft',      
      gray: color === 'gray',
      lightblue: color === 'lightblue',
      blue: color === 'blue',
      scienceBlue: color === 'science-blue'
    }"
      class="info-block"
  >
    <div v-if="content" class="info-block__content">
      <div class="info-block__header">
        <div class="title">
          <h2>{{ content.title }}</h2>
        </div>
        <div class="sub-title">
          <p>{{ content.subtitle }}</p>
        </div>
      </div>
      <a v-if="content.href" :href="content.href" class="info-block__btn">
        <div class="more">
          {{ $t("INDEX_INFO_BLOCK_MORE") }}
        <div class="strs"></div>
        </div>
      </a>
      <div class="info-block__btn-block" v-if="content.hrefPdf || content.hrefVideo">
        <a v-if="content.hrefPdf" :href="content.hrefPdf" class="info-block__btn" rel="download" target="_blank">
          <div class="more pdf-link">pdf</div>
        </a>
        <a v-if="content.hrefVideo" :href="content.hrefVideo" class="info-block__btn" target="_blank">
          <div class="more video-link">Видео</div>
        </a>
      </div>
    </div>
  </div>
</template>

<script scoped src="./info-block.js"></script>
<style lang="scss" scoped src="./info-block.scss"></style>
