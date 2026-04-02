--
-- PostgreSQL database dump
--

\restrict M7SGsfqhNCT6OpagDtj8EImKqTGjJImc0ops3MJdaCNAXgCFhiz03MnBZlwAB4D

-- Dumped from database version 18.2
-- Dumped by pg_dump version 18.2

-- Started on 2026-04-02 15:55:17

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- TOC entry 224 (class 1259 OID 24632)
-- Name: appointment_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.appointment_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.appointment_seq OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- TOC entry 223 (class 1259 OID 16478)
-- Name: appointments; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.appointments (
    app_id integer NOT NULL,
    patient_name character varying(100),
    email character varying(100),
    doctor_name character varying(100),
    appoint_date date,
    appoint_time character varying(100),
    reason text,
    appointment_id character varying(30) DEFAULT ((('APT-'::text || to_char((CURRENT_DATE)::timestamp with time zone, 'YYYY'::text)) || '-'::text) || lpad((nextval('public.appointment_seq'::regclass))::text, 6, '0'::text)),
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    status character varying(14) DEFAULT 'booked'::character varying
);


ALTER TABLE public.appointments OWNER TO postgres;

--
-- TOC entry 222 (class 1259 OID 16477)
-- Name: appointments_app_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.appointments_app_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.appointments_app_id_seq OWNER TO postgres;

--
-- TOC entry 5033 (class 0 OID 0)
-- Dependencies: 222
-- Name: appointments_app_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.appointments_app_id_seq OWNED BY public.appointments.app_id;


--
-- TOC entry 219 (class 1259 OID 16451)
-- Name: doctors; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.doctors (
    id integer CONSTRAINT docters_id_not_null NOT NULL,
    name character varying(100) CONSTRAINT docters_name_not_null NOT NULL,
    specialization character varying(100) CONSTRAINT docters_sepcialization_not_null NOT NULL,
    availability character varying(100) CONSTRAINT docters_availability_not_null NOT NULL,
    experience integer CONSTRAINT docters_experience_not_null NOT NULL,
    fees integer CONSTRAINT docters_fees_not_null NOT NULL,
    about text CONSTRAINT docters_about_not_null NOT NULL,
    image character varying(100) CONSTRAINT docters_image_not_null NOT NULL
);


ALTER TABLE public.doctors OWNER TO postgres;

--
-- TOC entry 221 (class 1259 OID 16468)
-- Name: userlog; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.userlog (
    id integer NOT NULL,
    user_name character varying(100),
    email character varying(100),
    password text,
    otp integer,
    otp_time timestamp without time zone
);


ALTER TABLE public.userlog OWNER TO postgres;

--
-- TOC entry 220 (class 1259 OID 16467)
-- Name: userlog_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.userlog_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.userlog_id_seq OWNER TO postgres;

--
-- TOC entry 5034 (class 0 OID 0)
-- Dependencies: 220
-- Name: userlog_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.userlog_id_seq OWNED BY public.userlog.id;


--
-- TOC entry 4867 (class 2604 OID 16481)
-- Name: appointments app_id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.appointments ALTER COLUMN app_id SET DEFAULT nextval('public.appointments_app_id_seq'::regclass);


--
-- TOC entry 4866 (class 2604 OID 16471)
-- Name: userlog id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.userlog ALTER COLUMN id SET DEFAULT nextval('public.userlog_id_seq'::regclass);


--
-- TOC entry 4878 (class 2606 OID 24631)
-- Name: appointments appointments_appointment_id_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.appointments
    ADD CONSTRAINT appointments_appointment_id_key UNIQUE (appointment_id);


--
-- TOC entry 4880 (class 2606 OID 16486)
-- Name: appointments appointments_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.appointments
    ADD CONSTRAINT appointments_pkey PRIMARY KEY (app_id);


--
-- TOC entry 4872 (class 2606 OID 16465)
-- Name: doctors docters_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.doctors
    ADD CONSTRAINT docters_pkey PRIMARY KEY (id);


--
-- TOC entry 4874 (class 2606 OID 41017)
-- Name: userlog unique_username; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.userlog
    ADD CONSTRAINT unique_username UNIQUE (user_name);


--
-- TOC entry 4876 (class 2606 OID 16476)
-- Name: userlog userlog_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.userlog
    ADD CONSTRAINT userlog_pkey PRIMARY KEY (id);


-- Completed on 2026-04-02 15:55:18

--
-- PostgreSQL database dump complete
--

\unrestrict M7SGsfqhNCT6OpagDtj8EImKqTGjJImc0ops3MJdaCNAXgCFhiz03MnBZlwAB4D

