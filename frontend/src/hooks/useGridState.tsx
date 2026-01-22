import { useState, useEffect } from "react";
import { Station } from "../types/station";
import { useMercureEvents } from "./useMercureEvents";

export default function useGridState() {
    const [stations, setStations] = useState<Record<string, Station>>({});
    const [selectedStation, setSelectedStation] = useState<Station | null>(null);
    const { stationEvent } = useMercureEvents();

    useEffect(() => {
        if (!stationEvent) return;

        if (stationEvent.type === 'STATION_CREATED') {
            const station = stationEvent.payload;
            const key = `${station.location.x}-${station.location.y}`;
            setStations((prev) => ({
                ...prev,
                [key]: station
            }));
        } else if (stationEvent.type === 'STATION_UPDATED') {
            const station = stationEvent.payload;
            const key = `${station.location.x}-${station.location.y}`;
            setStations((prev) => ({
                ...prev,
                [key]: station
            }));

            // If the updated station is the one currently selected, sync it
            if (selectedStation && selectedStation.id === station.id) {
                setSelectedStation(station);
            }
        } else if (stationEvent.type === 'STATION_DELETED') {
            setStations((prev) => {
                const next = { ...prev };
                const entryToRemove = Object.entries(next).find(([_, s]) => s.id === stationEvent.payload.id);
                if (entryToRemove) {
                    delete next[entryToRemove[0]];
                }
                return next;
            });
            if (selectedStation && selectedStation.id === stationEvent.payload.id) {
                setSelectedStation(null);
            }
        }
    }, [stationEvent]);

    const handleCellClick = async (x: string, y: string) => {
        const key = `${x}-${y}`;
        const existingStation = stations[key];

        if (existingStation) {
            setSelectedStation(existingStation);
            return;
        }

        let name = window.prompt("Nom de la borne de recharge ?", 'Station ' + x + '-' + y);
        if (!name) return;

        try {
            await fetch('http://127.0.0.1:8000/api/stationcharging', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id: crypto.randomUUID(),
                    name: name,
                    status: 'available',
                    location: { x, y }
                }),
            });
        } catch (error) {
            console.error('Error adding station:', error);
        }
    };

    const deleteStation = async (id: string) => {
        try {
            await fetch(`http://127.0.0.1:8000/api/stationcharging/${id}`, {
                method: 'DELETE'
            });
            setSelectedStation(null);
        } catch (error) {
            console.error('Error deleting station:', error);
        }
    };

    const repairStation = async (id: string) => {
        try {
            await fetch(`http://127.0.0.1:8000/api/stationcharging/${id}/repair`, {
                method: 'PATCH'
            });
            setSelectedStation(null);
        } catch (error) {
            console.error('Error repairing station:', error);
        }
    };

    return {
        stations,
        selectedStation,
        handleCellClick,
        closeModal: () => setSelectedStation(null),
        deleteStation,
        repairStation
    };
}