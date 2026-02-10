import http from '../services/http'

export const state =()=>({
  list: [],
  totalNews:0,
  currentNews:{
    title:'',
    content:'',
  },
})
export const mutations = {
  setNewsList(state, list) {
    state.list = list

  },
  setTotalNews(state, count) {
    state.totalNews = count
  },
  setCurrentNews(state, news){
    state.currentNews = news
  },
  clearCurrentNews(state){
    state.currentNews = {
      title:'',
      content:'',
    }
  },
}

export const actions = {
  getNewsList({ state, commit },params) {
    params.order = 1
    return this.$axios.$get('/news',{params}).then(resp => {
      commit('setTotalNews', resp.total)
      commit('setNewsList', resp.items)
      return resp.items
    })
  },
  getNewsById({ state, commit },id) {
    commit('clearCurrentNews')
    return this.$axios.$get('/news/' + id).then(resp => {
      commit('setCurrentNews', resp)
      return resp
    })
  },
}
