import { loadHospitals, getNearbyHospitals, getUserLocation } from "./hospital-model.js";

// Load once when your app starts (e.g. in useEffect / mounted hook)
await loadHospitals("/hospitals_scored.json");

// When user clicks your "Find Hospitals" button:
async function handleFindClick() {
  const { lat, lon } = await getUserLocation();

  const hospitals = getNearbyHospitals(lat, lon, {
    radiusKm: 50,      // search within 50 km
    topN: 10,          // return top 10 results
    minRating: 3.5     // optional: filter out low-rated ones
  });

  // hospitals is a plain array — feed it into your existing UI
  setResults(hospitals);  // React
  // or: this.hospitals = hospitals;  // Vue
}