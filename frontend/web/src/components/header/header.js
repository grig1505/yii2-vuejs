import _ from 'lodash'
import LanguageDropdown from '../language-dropdown/language-dropdown.vue'
import SearchBar from '~/components/search-bar/search-bar.vue'
import MobileMenu from '~/components/mobile-menu2/mobile-menu.vue'
import {cookiesService} from '../../services/cookies-service'


export default {

  name: 'VHeader',
  components: {
    LanguageDropdown,
    SearchBar,
    MobileMenu,
  },
  data() {
    return {
      focusSearchFlag: false,
      registrationPageFlag: false,
      toogleMenuFlag: false,
      loginFlag :false,
      lang:'ru',
      isSearchBarVisible: false,
    }
  },
  methods: {
    focusSearch() {
      this.focusSearchFlag = true
    },
    blurSearch() {
      this.focusSearchFlag = false
    },
    selectSearch(query) {
    },
    toogleMenu() {
      this.toogleMenuFlag = !this.toogleMenuFlag
    },
    debounceInput:
      _.debounce((event) => {
        if (event.target.value.length > 2) {
        }
      }, 500),
  },
  computed: {
    registrationPage() {
      if (this.$route.name == 'registration') {
        return true
      }
      return false
    },
  },
  watch: {
    '$route'(to, from) {
      // обрабатываем изменение параметров маршрута...
      this.toogleMenuFlag = false
      this.lang = cookiesService.gelLanguage()
    },
  },
  created() {
    this.lang = cookiesService.gelLanguage()
    if(cookiesService.getCookie()){
      this.loginFlag = true
    }
    if(process.browser) {
    this.$nuxt.$on('CHANGE-COOKIES', () => {
      if(cookiesService.getCookie()){
        this.loginFlag = true
      }else{
        this.loginFlag = false
      }
    })
    }
  },
}
