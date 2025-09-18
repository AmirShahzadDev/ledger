import { SVGAttributes } from 'react';

export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg {...props} viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg" fill="none">
            <circle cx="20" cy="20" r="18" fill="currentColor" opacity="0.12" />
            <text x="50%" y="54%" textAnchor="middle" fill="currentColor" fontSize="16" fontWeight="bold" fontFamily="sans-serif" dy=".3em" letterSpacing="2">CL</text>
        </svg>
    );
}
