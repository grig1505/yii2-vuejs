<template>
  <div class="all-products">
    <div class="all-products__content">
      <h1>{{ $t('ALL_PRODUCTS') }}</h1>

      <p class="all-products__subheader">{{ $t('ALL_PRODUCTS_SUBTITLE') }}</p>

      <div class="all-products__alpha" v-if="$i18n.locale === 'ru'">
        <ul>
          <li v-for="item in getAlpha()" :key="item">
            <nuxt-link :to="`/all-products/${item}`">{{ item === 'all' ? $t('ALL') : item }}</nuxt-link>
          </li>
        </ul>
      </div>
 
      <nuxt-child class="all-products__products-list" v-if="$i18n.locale === 'ru'"/>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
export default {
  name: 'all-products',
  async fetch() {
    await this.$store.dispatch('content/getAllProducts')
  },
  methods: {
    getAlpha(){
      const ky = Object.keys(this.items)
      const collator = new Intl.Collator('ru')
      const sortArr = ky.sort((a, b) => {
        if(isNaN(a) && !isNaN(b)){
          return -1
        }else if(!isNaN(a) && isNaN(b)){
          return 1
        }
        return collator.compare(a, b)
      }) 
      return ['all'].concat(ky)
    },
  },
  computed: {
    ...mapGetters('content', {
      items: 'getAllProducts',
    }),
  },
}
</script>

<style scoped lang="scss">
.all-products {
  display: flex;
  justify-content: center;
  background: #fff;
}
.all-products__content {
  padding: 30px 32px 0;
  width: 90%;
}
.all-products__alpha {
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
          text-shadow: 1px 0px 0px #005da3;
        }
      }
    }
  }
}
.all-products__products-list {
  padding: 50px 0;
}
</style>
