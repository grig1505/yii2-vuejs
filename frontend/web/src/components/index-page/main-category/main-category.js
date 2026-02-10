import http from '../../../services/http'
import _ from "lodash"

export default {
  http,
  name: "main-category",
  props: ['deps'],
  computed: {
    sortedDeps() {
       return [...this.$store.state.content.index.deps].sort((a, b) => (a.title || '').toString().localeCompare((b.title || '').toString(), 'ru', { sensitivity: 'base' }));
        //return this.sortArrays(this.$store.state.content.index.deps);
    },
/*     sortedCategories() {
      return this.sortArrays(this.categories);
    }, */
  },
  methods: {
    sortArrays(categories) {
      return _.orderBy(categories, 'order' , 'asc');
    },
    linkStyle(link) {
      // Возвращает стиль с ссылкой на фоновое изображение для link
      if (link.icon) { 
        return { 
          backgroundImage: 'url(/departament-bg/'+link.icon+')' 
         }; 
      }else{
        return { backgroundImage: '' };
      }

    },
    async fetchData() {
       await this.$store.dispatch('content/getDeps')
    }
   
  },
  mounted()  {
    this.fetchData()
  }
}