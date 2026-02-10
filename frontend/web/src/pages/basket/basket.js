import PageTitle from '../../components/page-title/page-title.vue'
import BasketTable from '../../components/basket-table'
import { mapState, mapActions } from 'vuex'
export default {
  name: 'basket',
  components: { PageTitle, BasketTable },
  mounted() {
        
  },
  computed: {
    ...mapState('basket', ['basket']),
  },
  methods: {
    ...mapActions('basket', ['removeProductFromBasket']),
  },
}