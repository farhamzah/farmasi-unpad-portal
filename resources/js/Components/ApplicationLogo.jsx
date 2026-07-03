export default function ApplicationLogo(props) {
    return (
        <svg
            {...props}
            viewBox="0 0 48 48"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <rect
                x="4"
                y="4"
                width="40"
                height="40"
                rx="10"
                fill="currentColor"
                opacity="0.12"
            />
            <path
                d="M15 14h18v5H20v5h11v5H20v9h-5V14Z"
                fill="currentColor"
            />
            <path
                d="M29 30h5v8h-5v-8ZM23 24h17v5H23v-5Z"
                fill="currentColor"
            />
        </svg>
    );
}
