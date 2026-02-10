<template>
    <div class="company-menu">
      <ul class="desktop" :class="{ 'footer-company-menu': isFooterLinks }">
        <nuxt-link v-for="(link, index) in linkList"
                     :to="localePath({name:'company-page',params:{page:link.id}})"
                     :class="{active:$route.path.indexOf(link.id) !== -1 }"
                     :key="index"><li>{{link.title}}</li></nuxt-link>
      <a @click="openModal('feedback', '','true')">
         <li>{{ $t('FOOTER_FEEDBACK_TITLE') }}</li>
       </a>
      </ul>
      <div class="mobile" v-if="!isFooterLinks">
        <div class="title" @click="toogleMenu($event)">
          <span v-for="(title, index) in currentLink" :key="index">{{title.title}}</span>
        </div>
        <ul ref="mobileMenu">
          <nuxt-link v-for="(link, index) in linkList"
                       :to="localePath({name:'company-page',params:{page:link.id}})"
                       :class="{active:$route.path.indexOf(link.id) !== -1 }"
                       :key="index"><li>{{link.title}}</li></nuxt-link>

        </ul>
      </div>
    </div>
</template>

<script src="./company-menu.js"></script>

<style scoped lang="scss" src="./company-menu.scss"></style>
