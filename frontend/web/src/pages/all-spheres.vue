<template>
  <div class="all-spheres">
    <div class="all-spheres__content">
      <h1>{{ $t('HEADER_LINK_ALL_SPHERES') }}</h1>

      <p class="all-spheres__subheader">{{ $t('ALL_SPHERES_SUBTITLE') }}</p>

      <div class="all-spheres__alpha" v-if="$i18n.locale === 'ru'">
        <ul>
          <li v-for="item in getAlpha()" :key="item">
            <nuxt-link :to="`/all-spheres/${item}`">{{ item === 'all' ? $t('ALL') : item }}</nuxt-link>
          </li>
        </ul>
      </div>

      <nuxt-child class="all-spheres__spheres-list" v-if="$i18n.locale === 'ru'"/>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
export default {
  name: 'all-spheres',
  async fetch() {
    await this.$store.dispatch('content/getAllSpheres')
  },
  methods: {
    getAlpha() {
      return ['all'].concat(Object.keys(this.items))
    },
  },
  computed: {
    ...mapGetters('content', {
      items: 'getAllSpheres',
    }),
  },
}
</script>

<style scoped lang="scss">
.all-spheres {
  display: flex;
  justify-content: center;
  background: #fff;
}
.all-spheres__content {
  padding: 30px 32px 0;
  width: 90%;
}
.all-spheres__alpha {
  background:  #ededed;
  border-radius: 10px;
  padding: 10px 10px 0;
  ul {
    list-style: none;
    padding: 0;
    display: flex;
    flex-wrap: wrap;
    margin: 0;
    li {
      margin-left: 10px;
      margin-bottom: 10px;
      a {
        color: #005da3;
        text-decoration: underline;
        font-variant: small-caps;
        &.nuxt-link-exact-active {
          text-shadow: 1px 0 0 #005da3;
        }
      }
    }
  }
}
.all-spheres__spheres-list {
  padding: 50px 0;
}
</style>
