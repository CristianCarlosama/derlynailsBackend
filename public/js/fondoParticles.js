particlesJS("particles-js", {
    particles: {
        number: { value: 60 },
        color: { value: "#B68B4B" },
        shape: { type: "circle" },
        opacity: { value: 0.5 },
        size: { value: 3 },
        move: { enable: true, speed: 2 }
    },
    interactivity: {
        events: {
        onhover: { enable: true, mode: "repulse" },
        onclick: { enable: true, mode: "push" }
        }
    }
    });