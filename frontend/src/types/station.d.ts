

export type Station = {
    id: string;
    name: string;
    status: string;
    location: { x: number; y: number };
};

export type StationEvent =
    | { type: 'STATION_CREATED'; payload: Station }
    | { type: 'STATION_UPDATED'; payload: Station }
    | { type: 'STATION_DELETED'; payload: { id: string } };

