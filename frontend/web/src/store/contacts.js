import http from '../services/http'

export const state =()=>({
  contacts:[],
  totalContacts:0,
  currentContacts:{
    id:'',
    index:'',
    name:'',
    phone:'',
    address:'',
    phoneExt:'',
    fax:'',
    email:'',
    drivingDirections:'',
  },
})
export const mutations = {
  setTotalContacts(state, count) {
    state.totalContacts = count
  },
  setCurrentContacts(state, contacts){
    state.currentContacts = contacts
  },
  clearCurrentContacts(state){
    state.currentContacts = {
      id:'',
      index:'',
      name:'',
      phone:'',
      address:'',
      phoneExt:'',
      fax:'',
      email:'',
      drivingDirections:'',
    }
  },
  setContacts(state, contacts){
    state.contacts = contacts
  },
}

export const actions = {
  getContactsById({ state, commit },id) {
    commit('clearCurrentContacts')
    return this.$axios.$get('/contacts/' + id).then(resp => {
      commit('setCurrentContacts', resp)
      return resp
    })
  },
  getContacts({ state, commit }) {
    return this.$axios.$get(`/contacts?hl=${this.$i18n.locale}`, { useCache: false }).then(resp => {
      //commit('setTotalContacts', resp.total)
      commit('setContacts', resp)
      return resp
    })
  },
}
