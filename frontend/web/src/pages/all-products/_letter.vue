<template>
  <div class="products-list">

  <div v-for="(make, index) in splist" :key="index">
    <div class="products-list__letter">{{make.first}}</div>
         <ul>
            <li v-for="(item, k) in make.data" :key="k">
                        <nuxt-link
                        :to="localePath({
                        name: 'productName',
                        params: { productName: $urlRusLat(item['name']) + '-' + item.id }
                      })"
                        v-text="item['name']"
                      />
            </li>
         </ul> 
    </div>
  </div>
</template>
<script>
import { mapGetters } from "vuex"
import _ from "lodash"
export default {
  name: "",
  head(){
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.$route.params.letter == 'all'? 'Все продукты ЕТС А-Я' : 'Продукты ЕТС на '+this.$route.params.letter,
      meta: [
        {
          hid: 'description',
          name: 'description',
          content: this.$route.params.letter == 'all'? 'Полный список химических продуктов в алфавитном порядке.' : 'Список химических продуктов на '+this.$route.params.letter,
        },
        ...i18nSeo.meta,
      ],
      link:[...i18nSeo.link],
    }
  },
  data(){
    return{

    }
  },
  methods: {
    getItems(){
      //console.log("Items :"+ this.$route.params.letter) // all
      //console.log("getItems :"+ this.getAllItemsByLetter(this.$route.params.letter)) [object Object]
      return this.getAllItemsByLetter(this.$route.params.letter)
    },
  },
  computed: {
    ...mapGetters("content", {
      getAllItemsByLetter: "getAllItemsByLetter",
    }),
    /* splist2(){
      var spisok = {}
      this.getItems().forEach(item => {
        if (spisok[item.bukva] == undefined) {
          spisok[item.bukva] = []
          spisok[item.bukva].push(item)
        } else {
          spisok[item.bukva].push(item)
        }
      })
      return spisok
    },  */      
    splist(){  
      const collator = new Intl.Collator(["ru", "en"], {numeric: true})
      let arr = this.getItems().slice(0).sort((a, b) => {
        let numA = (/^\d+/).test(a.name), numB = (/^\d+/).test(b.name)
        if (numA && !numB) return 1
        if (!numA && numB) return -1
        return collator.compare(
          a.name,
          b.name
        )}
      )
      const modmas = []
      let temp = {}
      for(const el of arr) {
        const first = el.name[0].toUpperCase()
        if (temp.first != first) {
          temp = {
            first,
            data: [],
          }
          modmas.push(temp)
        }
        temp.data.push(el)
      }
      //console.log(modmas)
      const keys = modmas.map(({first}) => first)
      //console.log(keys)     
      return modmas  

    },

  },
}
</script>

<style lang="scss" scoped>
.products-list {
  &__letter {
    font-size: 2em;
    font-weight: 600;
  }
  ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    margin: 0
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
