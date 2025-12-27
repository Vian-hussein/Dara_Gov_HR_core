import React, { useState } from 'react';

const Tabs = ({ children, defaultTab = 0 }) => {
    const [activeTab, setActiveTab] = useState(defaultTab);

    const tabs = React.Children.map(children, (child) => {
        if (child && child.props.label) {
            return {
                label: child.props.label,
                icon: child.props.icon,
                component: child,
            };
        }
        return null;
    }).filter(Boolean);

    return (
        <div className="tabs-container">
            <ul className="nav nav-tabs mb-3" role="tablist">
                {tabs.map((tab, index) => (
                    <li key={index} className="nav-item" role="presentation">
                        <button
                            className={`nav-link ${activeTab === index ? 'active' : ''}`}
                            onClick={() => setActiveTab(index)}
                            type="button"
                            role="tab"
                        >
                            {tab.icon && <span className="me-2">{tab.icon}</span>}
                            {tab.label}
                        </button>
                    </li>
                ))}
            </ul>
            <div className="tab-content">
                {tabs.map((tab, index) => (
                    <div
                        key={index}
                        className={`tab-pane ${activeTab === index ? 'active' : ''}`}
                        role="tabpanel"
                    >
                        {activeTab === index && tab.component}
                    </div>
                ))}
            </div>
        </div>
    );
};

export const Tab = ({ children }) => {
    return <div>{children}</div>;
};

export default Tabs;



