import modal from '~/components/modals/modal.vue'
import {cookiesService} from '../../services/cookies-service'
import managerName from '@/services/managerName'
import FormFeedback from '~/components/form-feedback/form-feedback.vue'
import Breadcrumb from '~/components/breadcrumb/breadcrumb.vue'
import { mapState } from 'vuex'

export default {
  name: "category-content",
  props:['category'],
  components:{
    modal,
    Breadcrumb,
    FormFeedback,
  },
  data(){
    return {
      modalFlag: false,
      modalType:'',
      modalData:{},
      linkSite: process.env.VUE_APP_LINK_SITE,
    }
  },
  methods:{
    openModalFeedback(){
      var params = {
        type:'application',
        data:{
          departmentId: this.$store.state.catalog.currentDepartament.id,
        },
      }
      this.$nuxt.$emit('OPEN-MODAL',params)


    },
    translit(text){
      return managerName(text)
    },
  },
  created() {
    //console.log('category-content '+ this.$store.state.catalog.currentCategory.id)
  },
  computed:{
    ...mapState('catalog', ['currentDepartament']),
    image(){
      if(!this.$store.state.catalog.currentDepartament.original_id) {
        return this.imageSrc
      }
      this.imageSrc = ''
      switch (this.$store.state.catalog.currentDepartament.original_id) {
      case '9504c8a5-f250-11e8-80fb-ed10c4d5b194':
        this.imageSrc = 'fibers_web.jpg'
        break
      case "455a45fa-f254-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'composites_web.jpg'
        break
      case "59cc3655-f2d9-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'cosmetics_web.jpg'
        break
      case "990a7119-f25c-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'oilgas_web.jpg'
        break
      case "5473db5e-f256-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'food_web.jpg'
        break
      case "7ce05c4a-f21d-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'plastics_web.jpg'
        break
      case "ca0b18f3-f216-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'coatings_web.jpg'
        break
      case "2d07979b-f2d9-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'solvents_web.jpg'
        break
      case "cba96dd3-f24b-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'mrg_web.jpg'
        break
      case "840200af-f258-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'specialties_web.jpg'
        break
      case "8a12b15e-f21d-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'construction_web.jpg'
        break
      case "af916cf9-f257-11e8-80fb-ed10c4d5b194":
        this.imageSrc = 'pharma_web.jpg'
        break
      case "856bbc0d-7817-11eb-8125-d7cef449f943":
        this.imageSrc = 'poliuretan_web.jpg'
        break  
      default:
        this.imageSrc = ''
      }
      return this.imageSrc
    },
    crumbs(){
      const catalog = {
        title: this.$t('BREADCRUMBS_CATALOG'),
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog`,
      }

      if (!this.currentDepartament.id) return [catalog]

      const depart = {
        title: `${this.currentDepartament.title[0]}${this.currentDepartament.title.toLowerCase().slice(1)}`,
        url: `${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog/${this.$urlRusLat(this.currentDepartament.url)}-${this.currentDepartament.id}`,
      }
      const { id } = this.category
      let tree = []

      const allCategories = this.currentDepartament.categories

      const crumbSerializer = category => ({
        title: category.title,
        url:`${this.$i18n.locale === 'ru' ? '' : `/${this.$i18n.locale}`}/catalog/${this.$urlRusLat(category.url)}-${category.id}`,
      })
      outer: for (let i=0; i<allCategories.length; i++){
        if (allCategories[i].id === id) {
          tree.push(crumbSerializer(allCategories[i]))
          break outer
        } else {
          const children = allCategories[i].children
          if (children.length > 0) {
            for (let j=0; j<children.length; j++){
              if (children[j].id === id) {
                tree.push(
                  crumbSerializer(allCategories[i]),
                  crumbSerializer(children[j]))
                break outer
              } else {
                const children2 = children[j].children
                if (children2.length > 0){
                  for (let k=0; k<children2.length; k++){
                    if (children2[k].id === id) {
                      tree.push(
                        crumbSerializer(allCategories[i]),
                        crumbSerializer(children[j]),
                        crumbSerializer(children2[k]))
                      break outer
                    } else {
                      const children3 = children2[k].children
                      if (children3 && children3.length>0){
                        for (let z=0; z<children3.length; z++){
                          if (children3[z].id === id) {
                            tree.push(
                              crumbSerializer(allCategories[i]),
                              crumbSerializer(children[j]),
                              crumbSerializer(children2[k]),
                              crumbSerializer(children3[z]))
                            break outer
                          }
                        }
                      }
                    }
                  }
                } else {
                  continue
                }
              }
            }
          }
        }
      }
      tree = this.$i18n.locale === 'ru' ? tree : tree.slice(0,2)

      return [catalog, depart, ...tree]
    },

    myHostNameDomain() {
      return this.$config.myHostNameDomain;
    },
  
    
  },
  mounted() {
    this.$nextTick(() => {
      const descriptionElement = this.$el.querySelector('.description');
      // Применить стили к descriptionElement
    });
  }


}
