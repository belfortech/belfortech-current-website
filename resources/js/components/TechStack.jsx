import React from 'react';
import { motion } from 'framer-motion';
import { useInView } from 'framer-motion';
import { useRef } from 'react';

const TechItem = ({ icon, name, delay = 0 }) => {
  const ref = useRef(null);
  const isInView = useInView(ref, { once: true });

  return (
    <motion.div
      ref={ref}
      initial={{ opacity: 0, scale: 0.5, rotateY: -90 }}
      animate={
        isInView
          ? { opacity: 1, scale: 1, rotateY: 0 }
          : { opacity: 0, scale: 0.5, rotateY: -90 }
      }
      transition={{
        duration: 0.6,
        delay,
        ease: [0.25, 0.4, 0.25, 1]
      }}
      whileHover={{
        y: -5,
        scale: 1.05,
        transition: { duration: 0.2 }
      }}
      className="tech-item"
    >
      <motion.i
        className={icon}
        animate={{
          backgroundPosition: ['0% 50%', '100% 50%', '0% 50%']
        }}
        transition={{
          duration: 3,
          repeat: Infinity,
          ease: 'linear'
        }}
      />
      <span>{name}</span>
    </motion.div>
  );
};

const TechStack = ({ technologies }) => {
  return (
    <div className="tech-stack-grid">
      {technologies.map((tech, index) => (
        <TechItem
          key={tech.name}
          icon={tech.icon}
          name={tech.name}
          delay={index * 0.1}
        />
      ))}
    </div>
  );
};

export default TechStack;
