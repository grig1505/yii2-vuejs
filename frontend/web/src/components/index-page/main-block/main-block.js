import http from '../../../services/http'
import _ from "lodash"
export default {
  http,
  name: "main-block",
  props:['categories'],
  methods: {
    sortArrays(categories) {
      return _.orderBy(categories, 'sort', 'asc')
    },
    
  },
}
