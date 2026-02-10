import http from '../services/http'
import {cookiesService} from '../services/cookies-service'
export const state = ()=>({
  personal:{name:'', city:'', phone:'', email:'', company:''},
  managers:[],
})
export const mutations = {
  setPersonalData(state, data) {
    state.personal = data
  },
  setManagers(state, managers) {
    state.managers = managers
  },
}

export const actions = {
  getUserData({ state, commit }) {
    return this.$axios.$get('/user',).then(resp => {
      commit('setPersonalData', resp.personal)
      commit('setManagers', resp.managers)
      return resp
    }).catch(()=>{
      cookiesService.deleteCookie()
      this.$router.push({path:'/registration',query:{tab : 'authorization' }})
    })
  },
  setUserData({ state, commit },data) {
    commit('setManagers', data.managers)
    commit('setPersonalData', data.personal)
    return data

  },
}
