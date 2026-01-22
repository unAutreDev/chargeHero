import { useState, useEffect } from 'react';
import './App.scss';
import Grid from './features/chargingGrid/components/Grid';
import { useMercureEvents } from './hooks/useMercureEvents';

function App() {

  const { stationEvent } = useMercureEvents();


  return (
    <div className="app-container">
      <header className="city-header">
        <div className="logo-section">
          <h1>Charge Hero ⚡</h1>
        </div>

      </header>

      <main className="grid-viewport">

      <div className="mercure-feed">
        <div className="feed-status">
          <span className="pulse-icon"></span>
          <strong>Mercure Event:</strong> {stationEvent?.type}
        </div>
      </div>
        <Grid gridSize={40} />
      </main>

    </div>
  );
}

export default App;
