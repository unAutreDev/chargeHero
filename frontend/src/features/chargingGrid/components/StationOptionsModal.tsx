
import { Station } from "../../../types/station";

interface StationOptionsModalProps {
    station: Station;
    onClose: () => void;
    onDelete: (id: string) => void;
    onRepair: (id: string) => void;
}

export default function StationOptionsModal({ station, onClose, onDelete, onRepair }: StationOptionsModalProps) {
    return (
        <div className="modal-overlay" onClick={onClose}>
            <div className="modal-content" onClick={(e) => e.stopPropagation()}>
                <h3>Management: {station.name}</h3>
                <div>id: {station.id}</div>
                <p>Status: <span className={`status-text status-${station.status}`}>{station.status}</span>
                </p>

                <div className="modal-actions">
                    {station.status === 'broken' ? (
                        <button className="btn btn-repair" onClick={() => onRepair(station.id)}>
                            Repair Station 🛠️
                        </button>
                    ) : (
                        <button className="btn btn-delete" onClick={() => onDelete(station.id)}>
                            Delete 🗑️
                        </button>
                    )}
                    <button className="btn btn-cancel" onClick={onClose}>Cancel</button>
                </div>
            </div>
        </div>
    );
}
