
import {EventBus} from "../services/eventBust"

export const state = ()=>({
  list: [],
  totalPublications:0,
  currentPublications:{
    title:'',
    content:'',
  },
})
export const mutations = {
  setPublicationsList(state, list) {
    state.list = list
  },
  setTotalPublications(state, count) {
    state.totalPublications = count
  },
  setCurrentPublications(state, publication){
    state.currentPublications = publication
  },
  clearCurrentPublications(state){
    state.currentPublications = {
      title:'',
      content:'',
    }
  },
}
export const actions = {
  getPublicationsList({ state, commit },params) {
    params.order = 1
    return this.$axios.$get('/publications',{params}).then(resp => {
      commit('setTotalPublications', resp.total)
      commit('setPublicationsList', resp.items)
      return resp
    })
  },
  getPublicationsById({ state, commit },id) {
    commit('clearCurrentPublications')
    return this.$axios.$get('/publications/' + id).then(resp => {
      commit('setCurrentPublications', resp)
      return resp
    }).catch((e)=>{
      // this.$router.replace( this.localePath('company-publications'))
      EventBus.$emit('ERROR')
    })
  },
}
