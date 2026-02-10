import LRUCache from 'lru-cache'

const cache = new LRUCache({
  maxAge: 1000 * 60 * 5,
  max: 101250,
})
export default cache
