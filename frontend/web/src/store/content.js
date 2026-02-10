import http from '../services/http'

export const state =()=>({
  index:{categories:[], deps:[],products:[],individual:[]},
  userAgreement:{title:'',content:''},
  content:{title:'',content:''},
  menuLinks:[],
  contacts:[],
  allProducts: [],
})
export const getters = {
  getCategories: (state) => state.index.categories,
  getDeps: (state) => state.index.deps,
  getAllProducts: state=>{
    const result = state.allProducts.reduce((acc, item) => {
      const first = item.name[0].toUpperCase()
      if (!acc[first]) {
        acc[first] = []
      }
      acc[first].push(item)
      return acc
    }, {})
    return result
  },

  getAllSpheres: state=>{
    const result = state.allProducts.reduce((acc, item) => {
      const first = item.name[0].toUpperCase()
      if (!acc[first]) {
        acc[first] = []
      }
      acc[first].push(item)
      return acc
    }, {})

    return result
  },
  getAllItemsByLetter: (state, getters)=>letter=>letter==='all' ? state.allProducts : getters.getAllProducts[letter],
  getAllItemsSpheresByLetter: (state, getters)=>letter=>letter==='all' ? state.allProducts : getters.getAllSpheres[letter],
}
export const mutations = {
  setContacts(state, content){
    state.contacts = content
  },
  setIndex(state, content) {
    state.index = content
  },
  setDeps(state, deps) {
    state.deps = deps
  },
  setUserAgreement(state, content) {
    state.userAgreement = content
  },
  setContent(state, content) {
    state.content = content
  },
  setMenuLinks(state, links){
    state.menuLinks = links
  },
  clearContent(state) {
    state.content = {title:'',content:''}
  },
  setAllProducts(state, data) {
    state.allProducts = data
  },
  setAllSpheres(state, data) {
    state.allProducts = data
  },
}
export const actions = {
  getContacts({ state, commit }) {
    return this.$axios.$get(`/contacts?hl=${this.$i18n.locale}`, { useCache: true }).then(resp => {
      commit('setContacts', resp)
      return resp
    })
  },
  getIndex({ state, commit }) {
    return this.$axios.$get(`/content?hl=${this.$i18n.locale}`, { useCache: true }).then(resp => {
      commit('setIndex', resp)
      return resp
    })
  },
 
  getUserAgreement({ state, commit }) {
    return this.$axios.$get(`/page/user-agreement?hl=${this.$i18n.locale}`, { useCache: true }).then(resp => {
      commit('setUserAgreement', resp)
      return resp
    })
  },
  getContent({ state, commit },id) {
    commit('clearContent')
    return this.$axios.$get('/page/'+id).then(resp => {
      commit('setContent', resp)
      return resp
    }).catch((error)=>{
      this.$router.replace('/company/about-us')
    })
  },
  async getMenuLinks({ state, commit }) {
    return await this.$axios.$get(`/page?hl=${this.$i18n.locale}`, { useCache: true }).then(resp => {
      commit('setMenuLinks', resp)
      return resp
    })
  },
   
  async getDeps({ state, commit }) {
    return await this.$axios.$get(`/departments-on-main?hl=${this.$i18n.locale}`, { useCache: false }).then(resp => {
      commit('setDeps', resp)
      return resp
    })
  }, 
   
  async getAllProducts({ state, commit }) {
    return await this.$axios.$get(`/all-products?hl=${this.$i18n.locale}`, { useCache: true })
      .then(resp=>{
        commit('setAllProducts', resp)
        return resp
      })
  },
  async getAllSpheres({ state, commit }) {
    return await this.$axios.$get(`/all-spheres?hl=${this.$i18n.locale}`, { useCache: true })
      .then(resp=>{
        commit('setAllSpheres', resp)
        return resp
      })
  },
}
