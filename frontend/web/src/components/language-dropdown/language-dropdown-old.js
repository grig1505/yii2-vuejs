export default {
  name: "LanguageDropdown",
  data(){
    return{
      dropdownLanguage:false,
    }
  },
  methods:{
    changeLanguage(lang){
      this.dropdownLanguage = false
    },
  },
  created() {
    if(process.browser){
      document.addEventListener('click',  (event) => {
        if(this.dropdownLanguage && !event.target.classList.contains('languageFlag')){
          this.dropdownLanguage=false
        }

      })
    }
  },
}
