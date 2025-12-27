import React from 'react';
import { useLanguage } from '../../context/LanguageContext';

const StatusBadge = ({ status }) => {
    const { t } = useLanguage();

    const statusConfig = {
        active: { class: 'badge-success', label: t('active') },
        inactive: { class: 'badge-danger', label: t('inactive') },
        on_leave: { class: 'badge-warning', label: t('onLeave') },
        retired: { class: 'badge-info', label: t('retired') },
        terminated: { class: 'badge-danger', label: t('terminated') },
    };

    const config = statusConfig[status] || { class: 'badge-info', label: status };

    return (
        <span className={`badge ${config.class}`}>
            {config.label}
        </span>
    );
};

export default StatusBadge;


