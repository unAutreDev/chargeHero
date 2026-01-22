

import { useEffect, useState } from 'react';
import type { StationEvent } from '../types/station';


export function useMercureEvents() {
  const [stationEvent, setStationEvent] = useState<StationEvent | null>(null);

  useEffect(() => {
    const url = new URL('http://localhost:3000/.well-known/mercure');
    url.searchParams.append('topic', 'https://charge-hero.com/status');

    const eventSource = new EventSource(url);

    eventSource.onmessage = (event) => {
      try {
        const parsed = JSON.parse(event.data);
        console.log(parsed);
        setStationEvent(parsed);
      } catch (e) {
        console.error('Mercure parse error', e);
      }
    };

    return () => eventSource.close();
  }, []);

  return { stationEvent };
}


