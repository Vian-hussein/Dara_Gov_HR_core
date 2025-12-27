import React from 'react';
import { Link, useLocation } from 'react-router-dom';
import { useLanguage } from '../../context/LanguageContext';

const Sidebar = ({ isOpen, onClose }) => {
    const location = useLocation();
    const { t } = useLanguage();

    const navigationItems = [
        {
            title: t('dashboard'),
            icon: '📊',
            path: '/',
        },
        {
            section: 'hr',
            items: [
                { title: t('employees'), icon: '👥', path: '/employees' },
                { title: t('departments'), icon: '🏢', path: '/departments' },
                { title: t('departmentTypes'), icon: '🏷️', path: '/department-types' },
                { title: t('offices'), icon: '🏛️', path: '/offices' },
                { title: t('positions'), icon: '💼', path: '/positions' },
            ],
        },
        {
            section: 'system',
            items: [
                { title: t('classifications'), icon: '📋', path: '/classifications' },
                { title: t('services'), icon: '⚙️', path: '/services' },
                { title: t('assignments'), icon: '📝', path: '/assignments' },
                { title: t('assignmentTypes'), icon: '📄', path: '/assignment-types' },
                { title: t('leaves'), icon: '🏖️', path: '/leaves' },
                { title: t('leaveTypes'), icon: '📑', path: '/leave-types' },
                { title: t('attendance'), icon: '✅', path: '/attendance' },
            ],
        },
        {
            section: 'other',
            items: [
                { title: t('reports'), icon: '📈', path: '/reports' },
                { title: t('schema'), icon: '🗂️', path: '/schema' },
                { title: t('settings'), icon: '⚙️', path: '/settings' },
            ],
        },
    ];

    const isActive = (path) => location.pathname === path;

    return (
        <>
            {isOpen && (
                <div className="sidebar-overlay open" onClick={onClose}></div>
            )}
            <div className={`sidebar ${isOpen ? 'open' : ''}`}>
                <div className="sidebar-header">
                    <div className="sidebar-logo">
                        <span>🏛️</span>
                        <span>نظام الموارد البشرية</span>
                    </div>
                </div>

                <nav className="sidebar-nav">
                    {navigationItems.map((item, index) => {
                        if (item.path) {
                            // Single item
                            return (
                                <Link
                                    key={index}
                                    to={item.path}
                                    className={`nav-item ${isActive(item.path) ? 'active' : ''}`}
                                    onClick={onClose}
                                >
                                    <span>{item.icon}</span>
                                    <span>{item.title}</span>
                                </Link>
                            );
                        } else if (item.section && item.items) {
                            // Section with items
                            return (
                                <div key={index} className="nav-section">
                                    {item.items.map((subItem, subIndex) => (
                                        <Link
                                            key={subIndex}
                                            to={subItem.path}
                                            className={`nav-item ${isActive(subItem.path) ? 'active' : ''}`}
                                            onClick={onClose}
                                        >
                                            <span>{subItem.icon}</span>
                                            <span>{subItem.title}</span>
                                        </Link>
                                    ))}
                                </div>
                            );
                        }
                        return null;
                    })}
                </nav>
            </div>
        </>
    );
};

export default Sidebar;


