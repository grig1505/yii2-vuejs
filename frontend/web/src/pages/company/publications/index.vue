<template>
  <div class="publications">
    <page-title :title="$t('COMPANY_PAGE_TITLE')"/>
    <div class="publications-wrap">
      <company-menu/>
      <div class="publications-container">
        <ul class="publications-list">
          <li class="publications-item" v-for="(publication, index) in publicationsList" :key="index">
            <nuxt-link :to="localePath({name:'company-publications-publicationId', params:{publicationId:publication.id}})" class="publications-title">{{publication.title}}
            </nuxt-link>
<!--            <div class="publications-date">{{publication.date}}</div>-->
          </li>
        </ul>
        <div class="pagination" v-if="pagination>1">
          <div class="nav-button left"
               v-if="pagination > 6"
               @click="goPagination(currentOffset - 1)"
               :class="{'disabled': currentOffset === 1}">
          </div>
          <div class="pagination-container" v-if="pagination <= 6">
            <span v-for="offset in pagination" :key="offset" @click="goPagination(offset)" :class="{active:offset === currentOffset}">{{offset}} </span>
          </div>
          <div class="pagination-container" v-if="pagination > 6">
       <span v-for="offset of currentPagination"  :key="offset"  @click="goPagination(offset)"
             v-if="(currentPagination - offset < 3) && (currentPagination < pagination - 2)"
             :class="{active:offset === currentOffset}">{{offset}} </span>
            <span>...</span>
            <span v-for="offset of pagination"  :key="offset"  @click="goPagination(offset)"
                  v-if="(offset >= pagination - 2 ) || (currentPagination >= pagination - 2 && (offset >= pagination - 5 ) ) "
                  :class="{active:offset === currentOffset}">{{offset}} </span>
          </div>

          <div class="nav-button right"
               v-if="pagination > 6"
               :class="{'disabled': currentOffset === pagination}"
               @click="goPagination(currentOffset + 1)">
          </div>
        </div>
      </div>

    </div>

  </div>
</template>

<script src="./publications.js"></script>

<style scoped lang="scss" src="./publications.scss"></style>
