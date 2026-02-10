import CompanyMenu from '~/components/company-menu/company-menu.vue'
import HtmlContent from '~/components/html-content/html-content.vue'
import PageTitle from '~/components/page-title/page-title.vue'
import hhru from '~/components/hhru/index.vue'
import ButtonLink from '~/components/button-link/button-link.vue'
export default {
  name: "about-us",
  components:{
    CompanyMenu,
    HtmlContent,
    PageTitle,
    hhru,
    ButtonLink,
  },
  head() {
    const i18nSeo = this.$nuxtI18nSeo()
    return {
      title: this.content.title,
      meta: [...i18nSeo.meta ],
      link:[ 
        ...i18nSeo.link, 
      ],
    }
  },
  computed:{
    content(){
      return this.$store.state.content.content
    },
    namepage(){
      return this.$route.params.page
    },
  },
  async asyncData({store, route, app}) {
    const page = route.params.page
    const voc = {
      collaboration: {
        title: app.i18n.t('META_COMPANY_COLLABORATION_TITLE'),
        description: app.i18n.t('META_COMPANY_COLLABORATION_DESCRIPTION'),
      },
      tenders: {
        title: app.i18n.t('META_COMPANY_TENDERS_TITLE'),
        description: app.i18n.t('META_COMPANY_TENDERS_DESCRIPTION'),
      },
      'expert-system': {
        title: app.i18n.t('META_COMPANY_EXPERT_SYSTEM_TITLE'),
        description: app.i18n.t('META_COMPANY_EXPERT_SYSTEM_DESCRIPTION'),
      },
      career: {
        title: app.i18n.t('META_COMPANY_CAREER_TITLE'),
        description: app.i18n.t('META_COMPANY_CAREER_DESCRIPTION'),
      },
      'technical-center': {
        title: app.i18n.t('META_COMPANY_TC_TITLE'),
        description: app.i18n.t('META_COMPANY_TC_DESCRIPTION'),
      },
      'exhibition-calendar': {
        title: app.i18n.t('META_COMPANY_EC_TITLE'),
        description: app.i18n.t('META_COMPANY_EC_DESCRIPTION'),
      },
      'about-us': {
        title: app.i18n.t('META_COMPANY_ABOUT_TITLE'),
        description: app.i18n.t('META_COMPANY_ABOUT_DESCRIPTION'),
      },
      'sustainability': {
        title: app.i18n.t('META_COMPANY_SUSTAINABILITY_TITLE'),
        description: app.i18n.t('META_COMPANY_SUSTAINABILITY_DESCRIPTION'),
      },
      'responsible-care': {
        title: app.i18n.t('META_COMPANY_RESPONSIBLE_CARE_TITLE'),
        description: app.i18n.t('META_COMPANY_RESPONSIBLE_CARE_DESCRIPTION'),
      },
      'privacy-policy': {
        title: app.i18n.t('FOOTER_TITLE_PPOLICE'),
        description: app.i18n.t('FOOTER_TITLE_PPOLICE'),
      },
      'popd': {
        title: app.i18n.t('FOOTER_TITLE_POPD'),
        description: app.i18n.t('FOOTER_TITLE_POPD'),
      },
    }
    if (voc[page]) {
      store.dispatch('meta/setMeta', voc[page])
    }
  },
  async fetch(){
    await this.$store.dispatch('content/getContent',this.$route.params.page)
  },
  watch: {
    '$i18n.locale'() {
      this.$store.dispatch('content/getContent',this.$route.params.page)
    },
  },

}
