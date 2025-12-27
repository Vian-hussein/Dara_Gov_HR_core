import React from 'react';

const StatCard = ({ icon, label, value, change, color = 'primary' }) => {
    return (
        <div className="stat-card">
            <div className={`stat-icon ${color}`}>
                {icon}
            </div>
            <div className="stat-info">
                <div className="stat-label">{label}</div>
                <div className="stat-value">{value}</div>
                {change && (
                    <div className={`stat-change ${change > 0 ? 'positive' : 'negative'}`}>
                        {change > 0 ? '↑' : '↓'} {Math.abs(change)}%
                    </div>
                )}
            </div>
        </div>
    );
};

export default StatCard;


