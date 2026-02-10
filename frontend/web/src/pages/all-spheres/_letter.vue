<template>
  <div class="spheres-list">
    <div v-show="$route.params.letter !== 'all'" class="spheres-list__letter">{{ $route.params.letter }}</div>
    <ul>
      <li v-for="item in getItems()" :key="item.name">
        <nuxt-link
            :to="`/catalog/2019/spheres/${item.id}`"
            v-text="item.name"
        />
      </li>
    </ul>
  </div>
</template>

<script>
import { mapGetters } from "vuex"
export default {
  name: "",
  head(){
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$route.params.letter == 'all'? 'Все сферы применения продуктов ЕТС' : 'Сферы применения продуктов ЕТС на '+this.$route.params.letter,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: this.$route.params.letter == 'all'? 'Полный каталог продуктов по сферам применения в алфавитном порядке.' : 'Список сфер применения химических продуктов на '+this.$route.params.letter,
        },
        ...i18nSeo.meta,
      ],
      link:[...i18nSeo.link],
    }
  },
  methods: {
    getItems() {
      return this.getItemsByLetter(this.$route.params.letter)
    },
  },
  computed: {
    ...mapGetters("content", {
      getItemsByLetter: "getAllItemsSpheresByLetter",
    }),
  },
}
</script>

<style lang="scss" scoped>
.spheres-list {
  &__letter {
    font-size: 2em;
    font-weight: 600;
  }
  ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    margin: 0;
  }
  li {
    width: 25%;
    padding: 15px 30px 15px 2px;
    @media screen and (max-width: 1600px) {
      width: 33.33%;
    }
    @media screen and (max-width: 1100px) {
      width: 50%;
    }
    @media screen and (max-width: 560px) {
      width: 100%;
    }
  }
  a {
    padding: 0 2px;

    text-decoration: underline;
    color: #005da3;
    &:hover {
      color: #f6af33;
    }
  }
}
</style>
