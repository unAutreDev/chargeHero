
import { Station } from "../../../types/station";

export default function ChargingStation({ station }: { station: Station }) {
    return (
        <div className={`station status-${station.status}`}>
            {station.status === 'available' && '⚡'}
            {station.status === 'charging' && '🔌'}
            {station.status === 'broken' && '⚠️'}
            <div className="station-label">{station.name} {station.id}</div>
        </div>
    );
}