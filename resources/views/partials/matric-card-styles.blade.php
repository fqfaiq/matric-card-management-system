<style>
    .flip-card {
        width: 280px;
        height: 480px;
        perspective: 1000px;
        cursor: pointer;
    }
    .flip-card.profile-card {
        height: 460px;
    }
    .flip-card-inner {
        position: relative;
        width: 100%;
        height: 100%;
        text-align: center;
        transition: transform 0.8s ease;
        transform-style: preserve-3d;
    }
    .flip-card-inner.flipped {
        transform: rotateY(180deg);
    }
    .flip-card-front,
    .flip-card-back {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 20px;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .flip-card-back {
        transform: rotateY(180deg);
    }
    .diploma-card .flip-card-front,
    .diploma-card .flip-card-back {
        background: linear-gradient(135deg, #d7d7d7, #a6a6a6);
        color: #000;
    }
    .bachelor-card .flip-card-front,
    .bachelor-card .flip-card-back {
        background: linear-gradient(135deg, #4caf50, #2e7d32);
        color: #fff;
    }
    .default-card .flip-card-front,
    .default-card .flip-card-back {
        background: linear-gradient(135deg, #e0e0e0, #bdbdbd);
    }
    .flip-card .logo {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin: 0 auto 15px;
    }
    .flip-card.matric-card-full .logo {
        width: 90px;
        height: 90px;
    }
    .flip-card .student-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 3px solid #fff;
        object-fit: cover;
        margin: 0 auto 20px;
    }
    .flip-card.matric-card-full .student-photo {
        width: 130px;
        height: 130px;
    }
</style>
