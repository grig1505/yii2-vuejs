import _ from "lodash"
import DropDown from '~/components/dropdown/dropdown.vue'
import ClickOutside from 'vue-click-outside'
import {EventBus} from '../../services/eventBust'

export default {
  components:{
    DropDown,
  },
  directives: { ClickOutside },
  name: "search-bar",
  props: {
    isSearchBarVisible: {
      type: Boolean,
      default: false,
    },
  },
  data(){
    return{
      focusSearchFlag:false,
      registrationPageFlag:false,
      searchInput:'',
      tempPreview:[
      ],
      openMenuMobileFlag: false,
    }
  },
  watch: {
    isSearchBarVisible(v) {
      if (v) {
        this.$nextTick(() => {
          this.$refs.searchInput.focus()
        })
      }
    },
  },

  methods:{
    focusSearch(event){
      this.focusSearchFlag=true
      this.tempPreview = []

    },
    toogleMenu2() {
      this.openMenuMobileFlag = ! this.openMenuMobileFlag
      console.log('Пускаем: '+this.openMenuMobileFlag)
      EventBus.$emit("userchange", this.openMenuMobileFlag) //Шина событий $emit (methods) -> $on (created)
    },
    blurSearch(){
      setTimeout(()=>{
        this.focusSearchFlag=false
      },300)
    },
    getType(type){
      if(type==='product') return 'Товар'
      if(type==='category') return 'Категория'
      if(type==='sphere') return 'Сфера применения'
    },
    selectSearch(query){
      this.searchInput = query
      this.$router.push({path:this.localePath('search'),query:{query : encodeURI(query) }})
      this.$emit('update:isSearchBarVisible', false)
    },
    closeSearchBar(e) {
      // Ignore opener button
      if (e && e.target && e.target.closest('.mobile-toggle-searchbar')) return null
      this.searchInput = ''
      this.$emit('update:isSearchBarVisible', false)
    },
    debounceInput:
      _.debounce( function(){
        if(this.searchInput.length>2){
          var params = {'query':this.searchInput}
          this.$axios.$get('/search/preview',{params}).then((data)=>{
            this.tempPreview = []
            for (var key in data){
              this.tempPreview.push({query:data[key].title , type:this.getType(data[key].type)})
            }
          })
        }else {
          this.tempPreview = []
        }
      }, 500),
    visnocat(){
      var cat = 'catalog-categoryName___'+this.$i18n.locale
      var prod = 'productName___ru'
      var indx = 'index___'+this.$i18n.locale
      var routs = this.$route.name
      if(routs === cat){
        return false
      }
      if(routs === prod){
        return false
      }
      if(routs === indx){
        return false
      }
      return true
    },
    viscat(){
      var cat = 'catalog-categoryName___'+this.$i18n.locale
      var prod = 'productName___ru'
      var indx = 'index___'+this.$i18n.locale
      var routs = this.$route.name
      if(routs === cat){
        return true
      }
      if(routs === prod){
        return true
      }
      if(routs === indx){
        return false
      }
      return false
    },
  },
  created() {

  },
}
